<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    public function readRooms()
    {
        return response()->json(Room::all());
    }

    public function readRoom($id)
    {
        $room = Room::find($id);
        if (!$room) return response()->json(['message' => 'Room not found'], 404);
        return response()->json($room);
    }

    public function createRoom(Request $request)
    {
        $validated = $request->validate([
            'RoomName' => 'required|string',
            'Features' => 'required|string',
            'Location' => 'required|string',
            'Capacity' => 'required|integer'
        ]);

        $room = Room::create($validated);
        return response()->json($room, 201);
    }

    public function updateRoom(Request $request, $id)
    {
        $room = Room::find($id);
        if (!$room) return response()->json(['message' => 'Room not found'], 404);

        $validated = $request->validate([
            'RoomName' => 'sometimes|required|string',
            'Features' => 'sometimes|required|string',
            'Location' => 'sometimes|required|string',
            'Capacity' => 'sometimes|required|integer'
        ]);

        $room->update($validated);

        return response()->json($room);
    }


    public function deleteRoom($id)
    {
        $room = Room::find($id);
        if (!$room) return response()->json(['message' => 'Room not found'], 404);

        $room->delete();
        return response()->json(['message' => 'Room deleted']);
    }
}
