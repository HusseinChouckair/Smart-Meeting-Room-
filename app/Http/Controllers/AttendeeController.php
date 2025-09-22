<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\User;
use App\Models\Meeting;
use Illuminate\Http\Request;

class AttendeeController extends Controller
{
    // Fixed method name - was "readAttendeees" with extra 'e'
    public function readAttendees()
    {
        return Attendee::with(['user', 'meeting'])->get();
    }

    public function readAttendee($id)
    {
        return Attendee::with(['user', 'meeting'])->findOrFail($id);
    }

    public function createAttendee(Request $request)
    {
        $request->validate([
            'UserID' => 'required|integer',
            'MeetingID' => 'required|integer',
        ]);

        // Check if user exists
        if (!User::where('id', $request->UserID)->exists()) {
            return response()->json(['error' => 'User does not exist'], 404);
        }

        // Check if meeting exists
        if (!Meeting::where('MeetingID', $request->MeetingID)->exists()) {
            return response()->json(['error' => 'Meeting does not exist'], 404);
        }

        $attendee = Attendee::create($request->all());

        return response()->json($attendee, 201);
    }

    public function updateAttendee(Request $request, $id)
    {
        $attendee = Attendee::findOrFail($id);

        $request->validate([
            'UserID' => 'integer',
            'MeetingID' => 'integer',
        ]);

        if ($request->has('UserID') && !User::where('id', $request->UserID)->exists()) {
            return response()->json(['error' => 'User does not exist'], 404);
        }

        if ($request->has('MeetingID') && !Meeting::where('MeetingID', $request->MeetingID)->exists()) {
            return response()->json(['error' => 'Meeting does not exist'], 404);
        }

        $attendee->update($request->all());

        return response()->json($attendee, 200);
    }

    public function deleteAttendee($id)
    {
        $attendee = Attendee::findOrFail($id);
        $attendee->delete();

        return response()->json(null, 204);
    }
}