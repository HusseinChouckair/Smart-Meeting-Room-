<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MeetingsHistory;
use App\Models\BookingsHistory;
use Illuminate\Support\Facades\DB;

class MeetingsLogController extends Controller
{
    // Get all meetings history with filters
    public function index(Request $request)
    {
        $query = DB::table('meetings_history as mh')
            ->leftJoin('bookings_history as bh', 'mh.BookingID', '=', 'bh.BookingID')
            ->leftJoin('users as u', 'bh.UserID', '=', 'u.id')
            ->select(
                'mh.MeetingID',
                'mh.Title',
                'mh.Agenda',
                'mh.BookingID',
                'bh.StartTime',
                'bh.EndTime',
                'bh.Status',
                'u.name as OrganizerName'
            );

        // Filter by status if given
        if ($request->has('status') && $request->status !== 'All') {
            $query->where('bh.Status', $request->status);
        }

        // Search by MeetingID or Title
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mh.MeetingID', 'like', "%$search%")
                  ->orWhere('mh.Title', 'like', "%$search%");
            });
        }

        $meetings = $query->orderBy('mh.MeetingID', 'desc')->get();

        return response()->json($meetings);
    }

    // Get related booking info for a meeting
    public function bookingInfo($meetingId)
    {
        // First get the meeting to find the BookingID
        $meeting = MeetingsHistory::where('MeetingID', $meetingId)->first();
        
        if (!$meeting) {
            return response()->json(['error' => 'Meeting not found'], 404);
        }

        // Then get the booking info using the BookingID
        $booking = BookingsHistory::where('BookingID', $meeting->BookingID)->first();
        
        if (!$booking) {
            return response()->json(['error' => 'Booking not found'], 404);
        }

        // Add the MeetingID to the response for completeness
        $booking->MeetingID = $meetingId;

        return response()->json($booking);
    }
}