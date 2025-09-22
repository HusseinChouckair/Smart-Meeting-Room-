<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\BookingsHistory;
use App\Models\Meeting;
use App\Models\MeetingsHistory;
use App\Models\Attendee;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Return all non-cancelled bookings from today forward and auto-cancel expired pending
    public function readBookings()
    {
        try {
            $this->autoCancelExpiredPendingBookings();

            $now = Carbon::now();
            $bookings = Booking::with(['meeting', 'user', 'room'])
                ->where('Status', '!=', 'cancelled')
                ->where('StartTime', '>=', $now->toDateTimeString())
                ->orderBy('StartTime')
                ->get()
                ->map(function ($b) {
                    return $this->formatBooking($b);
                });

            return response()->json($bookings);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch bookings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Return one booking
    public function readBooking($BookingID)
    {
        try {
            $booking = Booking::with(['meeting', 'user', 'room'])->find($BookingID);
            if (!$booking) return response()->json(['message' => 'Booking not found'], 404);
            return response()->json($this->formatBooking($booking));
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch booking',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Create booking + meeting with attendees (no cache; always persist attendees)
    public function createBooking(Request $request)
    {
        try {
            $validated = $request->validate([
                'RoomID'       => 'required|integer',
                'StartTime'    => 'required|date',
                'EndTime'      => 'required|date',
                'Title'        => 'required|string|max:255',
                'Agenda'       => 'nullable|string',
                'UserID'       => 'required|integer|exists:users,id',
                'Role'         => 'required|string',
                'AttendeeIDs'  => 'nullable|array',
                'AttendeeIDs.*'=> 'integer|exists:users,id'
            ]);

            $this->autoCancelExpiredPendingBookings();

            $userID   = $validated['UserID'];
            $userRole = $validated['Role'] ?? 'Employee';

            $room = Room::find($validated['RoomID']);
            if (!$room) return response()->json(['message' => 'Room not found'], 404);

            $start = Carbon::parse($validated['StartTime']);
            $end   = Carbon::parse($validated['EndTime']);

            if ($end <= $start) {
                return response()->json(['message' => 'End time must be after start time.'], 422);
            }
            if ($start <= Carbon::now()) {
                return response()->json(['message' => 'Start time must be in the future.'], 422);
            }

            // Conflicts with pending or confirmed (future only)
            $conflicts = Booking::where('RoomID', $validated['RoomID'])
                ->whereIn('Status', ['pending', 'confirmed'])
                ->where('StartTime', '>=', Carbon::now()->toDateTimeString())
                ->where(function ($q) use ($start, $end) {
                    $q->where('StartTime', '<', $end->toDateTimeString())
                      ->where('EndTime', '>', $start->toDateTimeString());
                })
                ->with('meeting')
                ->get();

            if ($conflicts->count() > 0) {
                $conflictList = $conflicts->map(function ($c) {
                    return [
                        'BookingID'    => $c->BookingID,
                        'Title'        => optional($c->meeting)->Title ?? 'Untitled',
                        'MeetingTitle' => optional($c->meeting)->Title ?? 'Untitled',
                        'StartTime'    => $c->StartTime,
                        'EndTime'      => $c->EndTime,
                        'Status'       => $c->Status
                    ];
                });
                return response()->json([
                    'message'   => 'Time conflict detected with existing bookings.',
                    'conflicts' => $conflictList
                ], 409);
            }

            $status = ($userRole === 'Admin') ? 'confirmed' : 'pending';

            DB::beginTransaction();

            // Booking
            $booking = Booking::create([
                'RoomID'    => $validated['RoomID'],
                'UserID'    => $userID,
                'StartTime' => $start->toDateTimeString(),
                'EndTime'   => $end->toDateTimeString(),
                'Status'    => $status
            ]);

            // Meeting
            $meeting = Meeting::create([
                'Title'     => $validated['Title'],
                'Agenda'    => $validated['Agenda'],
                'BookingID' => $booking->BookingID
            ]);

            // Attendees — persist immediately for both Admin and Employee
            $attendeeIDs = $validated['AttendeeIDs'] ?? [];
            if (!empty($attendeeIDs)) {
                $this->createAttendeesFromIDs($meeting, $attendeeIDs);
            }

            // History entries right away
            BookingsHistory::updateOrCreate(
                ['BookingID' => $booking->BookingID],
                [
                    'RoomID'    => $booking->RoomID,
                    'UserID'    => $booking->UserID,
                    'StartTime' => $booking->StartTime,
                    'EndTime'   => $booking->EndTime,
                    'Status'    => $booking->Status
                ]
            );

            MeetingsHistory::updateOrCreate(
                ['MeetingID' => $meeting->MeetingID],
                [
                    'Title'     => $meeting->Title,
                    'Agenda'    => $meeting->Agenda,
                    'BookingID' => $meeting->BookingID
                ]
            );

            DB::commit();

            // Reload with relations for response
            $booking->load(['meeting', 'user', 'room']);

            return response()->json([
                'message' => $status === 'confirmed' ? 'Booking created and confirmed.' : 'Booking created as pending.',
                'booking' => $this->formatBooking($booking)
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create booking',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Get pending bookings from today forward
    public function pendingBookings()
    {
        try {
            $this->autoCancelExpiredPendingBookings();

            $now = Carbon::now();
            $pending = Booking::with(['meeting', 'user', 'room'])
                ->where('Status', 'pending')
                ->where('StartTime', '>=', $now->toDateTimeString())
                ->orderBy('StartTime')
                ->get()
                ->map(function ($b) {
                    $formatted = $this->formatBooking($b);

                    // Pull attendees from DB (not cache) even for pending
                    $attendees = [];
                    if ($b->meeting) {
                        $attendees = Attendee::with('user')
                            ->where('MeetingID', $b->meeting->MeetingID)
                            ->get()
                            ->map(function ($a) {
                                return [
                                    'id'    => $a->user->id,
                                    'name'  => $a->user->name,
                                    'email' => $a->user->email,
                                    'role'  => $a->user->role,
                                ];
                            });
                    }
                    $formatted['PendingAttendees'] = $attendees;

                    return $formatted;
                });

            return response()->json($pending);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch pending bookings',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Confirm booking
    public function confirmBooking($BookingID)
    {
        try {
            $this->autoCancelExpiredPendingBookings();

            $booking = Booking::with('meeting')->find($BookingID);
            if (!$booking) return response()->json(['message' => 'Booking not found'], 404);

            if (strtolower($booking->Status) !== 'pending') {
                return response()->json(['message' => 'Only pending bookings can be confirmed'], 422);
            }

            $start = Carbon::parse($booking->StartTime);
            $end   = Carbon::parse($booking->EndTime);

            // Conflicts with confirmed when confirming
            $conflicts = Booking::where('RoomID', $booking->RoomID)
                ->where('Status', 'confirmed')
                ->where('BookingID', '!=', $BookingID)
                ->where('StartTime', '>=', Carbon::now()->toDateTimeString())
                ->where('StartTime', '<', $end->toDateTimeString())
                ->where('EndTime', '>', $start->toDateTimeString())
                ->with('meeting')
                ->get();

            if ($conflicts->count() > 0) {
                $conflictList = $conflicts->map(function ($c) {
                    return [
                        'BookingID'    => $c->BookingID,
                        'Title'        => optional($c->meeting)->Title ?? 'Untitled',
                        'MeetingTitle' => optional($c->meeting)->Title ?? 'Untitled',
                        'StartTime'    => $c->StartTime,
                        'EndTime'      => $c->EndTime,
                        'Status'       => $c->Status
                    ];
                });
                return response()->json([
                    'message'   => 'Cannot confirm: conflicts with confirmed bookings.',
                    'conflicts' => $conflictList
                ], 409);
            }

            DB::beginTransaction();

            $booking->Status = 'confirmed';
            $booking->save();

            // Update histories
            BookingsHistory::updateOrCreate(
                ['BookingID' => $booking->BookingID],
                [
                    'RoomID'    => $booking->RoomID,
                    'UserID'    => $booking->UserID,
                    'StartTime' => $booking->StartTime,
                    'EndTime'   => $booking->EndTime,
                    'Status'    => 'confirmed'
                ]
            );

            if ($booking->meeting) {
                MeetingsHistory::updateOrCreate(
                    ['MeetingID' => $booking->meeting->MeetingID],
                    [
                        'Title'     => $booking->meeting->Title,
                        'Agenda'    => $booking->meeting->Agenda,
                        'BookingID' => $booking->meeting->BookingID
                    ]
                );
            }

            DB::commit();
            return response()->json(['message' => 'Booking confirmed successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to confirm booking',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Update booking
    public function updateBooking(Request $request, $BookingID)
    {
        try {
            $booking = Booking::find($BookingID);
            if (!$booking) return response()->json(['message' => 'Booking not found'], 404);

            $request->validate([
                'RoomID'    => 'integer',
                'StartTime' => 'date',
                'EndTime'   => 'date|after:StartTime',
                'Title'     => 'string|max:255',
                'Agenda'    => 'nullable|string',
                'Status'    => 'string|in:pending,confirmed,cancelled'
            ]);

            if ($request->has('RoomID') || $request->has('StartTime') || $request->has('EndTime')) {
                $roomID    = $request->RoomID ?? $booking->RoomID;
                $startTime = $request->StartTime ?? $booking->StartTime;
                $endTime   = $request->EndTime ?? $booking->EndTime;

                $conflicts = Booking::where('RoomID', $roomID)
                    ->where('BookingID', '!=', $booking->BookingID)
                    ->where('Status', '!=', 'cancelled')
                    ->where(function ($query) use ($startTime, $endTime) {
                        $query->whereBetween('StartTime', [$startTime, $endTime])
                              ->orWhereBetween('EndTime', [$startTime, $endTime])
                              ->orWhere(function ($q) use ($startTime, $endTime) {
                                  $q->where('StartTime', '<=', $startTime)
                                    ->where('EndTime', '>=', $endTime);
                              });
                    })
                    ->get();

                if ($conflicts->count() > 0) {
                    return response()->json([
                        'message'   => 'Time conflict detected',
                        'conflicts' => $conflicts
                    ], 409);
                }
            }

            $booking->update($request->all());

            return response()->json([
                'message' => 'Booking updated successfully',
                'booking' => $booking
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update booking',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Cancel booking
    public function cancelBooking($BookingID)
    {
        try {
            $booking = Booking::with('meeting')->find($BookingID);
            if (!$booking) return response()->json(['message' => 'Booking not found'], 404);

            DB::beginTransaction();

            // Delete attendees first (to avoid FK issues)
            if ($booking->meeting) {
                Attendee::where('MeetingID', $booking->meeting->MeetingID)->delete();
            }

            // Update booking history as cancelled
            BookingsHistory::updateOrCreate(
                ['BookingID' => $booking->BookingID],
                [
                    'RoomID'    => $booking->RoomID,
                    'UserID'    => $booking->UserID,
                    'StartTime' => $booking->StartTime,
                    'EndTime'   => $booking->EndTime,
                    'Status'    => 'cancelled'
                ]
            );

            // Update meeting history (no status column assumed)
            if ($booking->meeting) {
                MeetingsHistory::updateOrCreate(
                    ['MeetingID' => $booking->meeting->MeetingID],
                    [
                        'Title'     => $booking->meeting->Title,
                        'Agenda'    => $booking->meeting->Agenda,
                        'BookingID' => $booking->meeting->BookingID
                    ]
                );
                $booking->meeting->delete();
            }

            $booking->delete();

            DB::commit();

            return response()->json(['message' => 'Booking cancelled successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to cancel booking',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Booking attendees for both pending and confirmed (always from DB)
    public function getBookingAttendees($bookingID)
    {
        try {
            $booking = Booking::with('meeting')->find($bookingID);
            if (!$booking) return response()->json(['message' => 'Booking not found'], 404);

            if (!$booking->meeting) return response()->json([]);

            $attendees = Attendee::with('user')
                ->where('MeetingID', $booking->meeting->MeetingID)
                ->get()
                ->map(function ($attendee) {
                    return [
                        'id'    => $attendee->user->id,
                        'name'  => $attendee->user->name,
                        'email' => $attendee->user->email,
                        'role'  => $attendee->user->role
                    ];
                });

            return response()->json($attendees);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to get attendees',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Auto-cancel expired pending bookings
    private function autoCancelExpiredPendingBookings()
    {
        try {
            $now = Carbon::now();

            $expired = Booking::with('meeting')
                ->where('Status', 'pending')
                ->where('StartTime', '<', $now->toDateTimeString())
                ->get();

            if ($expired->count() > 0) {
                DB::beginTransaction();

                foreach ($expired as $booking) {
                    // Clean attendees first
                    if ($booking->meeting) {
                        Attendee::where('MeetingID', $booking->meeting->MeetingID)->delete();
                    }

                    // History as cancelled
                    BookingsHistory::updateOrCreate(
                        ['BookingID' => $booking->BookingID],
                        [
                            'RoomID'    => $booking->RoomID,
                            'UserID'    => $booking->UserID,
                            'StartTime' => $booking->StartTime,
                            'EndTime'   => $booking->EndTime,
                            'Status'    => 'cancelled'
                        ]
                    );

                    if ($booking->meeting) {
                        MeetingsHistory::updateOrCreate(
                            ['MeetingID' => $booking->meeting->MeetingID],
                            [
                                'Title'     => $booking->meeting->Title,
                                'Agenda'    => $booking->meeting->Agenda,
                                'BookingID' => $booking->meeting->BookingID
                            ]
                        );
                        $booking->meeting->delete();
                    }

                    $booking->delete();
                }

                DB::commit();
            }
        } catch (\Exception $e) {
            DB::rollBack();
            // Silent catch to avoid breaking callers
        }
    }

    // Helper: create attendees from user IDs
    private function createAttendeesFromIDs(Meeting $meeting, array $attendeeIDs = [])
    {
        if (empty($attendeeIDs)) return;

        foreach ($attendeeIDs as $userID) {
            if (User::where('id', $userID)->exists()) {
                Attendee::create([
                    'UserID'    => $userID,
                    'MeetingID' => $meeting->MeetingID
                ]);
            }
        }
    }

    // Normalize booking for frontend
    private function formatBooking(Booking $b)
    {
        return [
            'BookingID' => $b->BookingID,
            'MeetingID' => optional($b->meeting)->MeetingID,
            'Title'     => optional($b->meeting)->Title,
            'Agenda'    => optional($b->meeting)->Agenda,
            'RoomID'    => $b->RoomID,
            'RoomName'  => optional($b->room)->RoomName ?? optional($b->room)->Name,
            'StartTime' => $b->StartTime,
            'EndTime'   => $b->EndTime,
            'Organizer' => optional($b->user)->name ?? 'Unknown',
            'UserID'    => $b->UserID,
            'Status'    => strtolower($b->Status ?? 'unknown'),
        ];
    }
}
