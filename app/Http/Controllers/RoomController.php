<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        return response()->json(Room::orderBy('room_number')->paginate(10));
    }

    public function stats()
    {
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'Occupied')->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        return response()->json([
            'occupancy_rate' => $occupancyRate,
            'total_rooms' => $totalRooms,
            'occupied_rooms' => $occupiedRooms,
        ]);
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return response()->json(['message' => 'Room deleted successfully']);
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        Room::whereIn('id', $ids)->delete();

        return response()->json(['message' => 'Rooms deleted successfully']);
    }
}
