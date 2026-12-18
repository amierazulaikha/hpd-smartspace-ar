<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;

class EquipmentController extends Controller
{
    // Get all active equipment with their room information
    public function index(): JsonResponse
    {
        $equipment = Equipment::where('is_active', true)
            ->with('room')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Equipment retrieved successfully.',
            'data' => $equipment
        ]);
    }
}