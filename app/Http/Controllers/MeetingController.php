<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Booking;
use App\Models\Attendee;
use App\Models\BookingsHistory;
use App\Models\MeetingsHistory;

class MeetingController extends Controller
{
    // Get current & future confirmed meetings
    public function currentMeetings()
    {
        $now = now()->toDateTimeString();

        $meetings = Meeting::with(['booking.user','booking.room'])
            ->whereHas('booking', function($q) use ($now) {
                $q->where('EndTime', '>=', $now)
                  ->where('Status', 'confirmed');
            })
            ->orderBy('MeetingID')
            ->get();

        return $meetings->map(function ($meeting) {
            $booking  = $meeting->booking;
            $organizer = optional($booking->user)->name ?? 'N/A';
            return [
                'MeetingID' => $meeting->MeetingID,
                'Title'     => $meeting->Title,
                'Agenda'    => $meeting->Agenda,
                'StartTime' => $booking->StartTime ?? null,
                'EndTime'   => $booking->EndTime ?? null,
                'Organizer' => $organizer,
                'BookingID' => $meeting->BookingID,
                'RoomID'    => $booking->RoomID ?? null,
                'RoomName'  => optional($booking->room)->RoomName ?? optional($booking->room)->Name ?? null,
                'Status'    => $booking->Status ?? null
            ];
        });
    }

    // Get past confirmed meetings
    public function pastMeetings()
    {
        $now = now()->toDateTimeString();

        $meetings = Meeting::with(['booking.user','booking.room'])
            ->whereHas('booking', function($q) use ($now) {
                $q->where('EndTime', '<', $now)
                  ->where('Status', 'confirmed');
            })
            ->orderBy('MeetingID')
            ->get();

        return $meetings->map(function ($meeting) {
            $booking  = $meeting->booking;
            $organizer = optional($booking->user)->name ?? 'N/A';
            return [
                'MeetingID' => $meeting->MeetingID,
                'Title'     => $meeting->Title,
                'Agenda'    => $meeting->Agenda,
                'StartTime' => $booking->StartTime ?? null,
                'EndTime'   => $booking->EndTime ?? null,
                'Organizer' => $organizer,
                'BookingID' => $meeting->BookingID,
                'RoomID'    => $booking->RoomID ?? null,
                'RoomName'  => optional($booking->room)->RoomName ?? optional($booking->room)->Name ?? null,
                'Status'    => $booking->Status ?? null
            ];
        });
    }

    // Get single meeting details
    public function readMeeting($MeetingID)
    {
        $meeting = Meeting::with(['booking.user','booking.room'])->find($MeetingID);
        if (!$meeting) return response()->json(['message' => 'Meeting not found'], 404);

        $booking = $meeting->booking;
        $organizer = optional($booking->user)->name ?? 'N/A';

        return [
            'MeetingID' => $meeting->MeetingID,
            'Title'     => $meeting->Title,
            'Agenda'    => $meeting->Agenda,
            'StartTime' => $booking->StartTime ?? null,
            'EndTime'   => $booking->EndTime ?? null,
            'Organizer' => $organizer,
            'BookingID' => $meeting->BookingID,
            'RoomID'    => $booking->RoomID ?? null,
            'RoomName'  => optional($booking->room)->RoomName ?? optional($booking->room)->Name ?? null,
            'Status'    => $booking->Status ?? null
        ];
    }

    // Cancel meeting (admin)
    public function cancelMeeting($MeetingID)
    {
        $meeting = Meeting::find($MeetingID);
        if (!$meeting) return response()->json(['message' => 'Meeting not found'], 404);

        $booking = Booking::find($meeting->BookingID);

        // 1. Delete attendees first
        Attendee::where('MeetingID', $meeting->MeetingID)->delete();

        // 2. Update histories for booking and meeting
        if ($booking) {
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
            $booking->delete();
        }

        MeetingsHistory::updateOrCreate(
            ['MeetingID' => $meeting->MeetingID],
            [
                'Title'     => $meeting->Title,
                'Agenda'    => $meeting->Agenda,
                'BookingID' => $meeting->BookingID
            ]
        );

        $meeting->delete();

        return response()->json(['message' => 'Meeting cancelled successfully']);
    }
}
