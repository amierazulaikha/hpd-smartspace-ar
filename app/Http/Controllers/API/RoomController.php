<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class RoomController extends Controller
{
    // Get all active rooms and their active equipment
    public function index(): JsonResponse
    {
        $rooms = Room::where('is_active', true)
            ->with(['equipment' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Rooms retrieved successfully.',
            'data' => $rooms
        ]);
    }

    // Get one room by its ID
    public function show(string $id): JsonResponse
    {
        $room = Room::where('is_active', true)
            ->with(['equipment' => function ($query) {
                $query->where('is_active', true);
            }])
            ->find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Room not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Room retrieved successfully.',
            'data' => $room
        ]);
    }

    // Find a room using its room code
    public function showByCode(string $room_code): JsonResponse
    {
        $room = Room::where('room_code', $room_code)
            ->where('is_active', true)
            ->with(['equipment' => function ($query) {
                $query->where('is_active', true);
            }])
            ->first();

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Room not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Room retrieved successfully.',
            'data' => $room
        ]);
    }
}
