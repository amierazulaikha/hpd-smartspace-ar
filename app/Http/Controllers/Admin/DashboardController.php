<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_rooms' => Room::count(),
            'active_rooms' => Room::where('is_active', true)->count(),
            'total_equipment' => Equipment::count(),
            'total_quantity' => Equipment::sum('quantity'),
            'good_count' => Equipment::where('condition', 'Good')->count(),
            'maintenance_count' => Equipment::where('condition', 'Under Maintenance')->count(),
            'damaged_count' => Equipment::where('condition', 'Damaged')->count(),
        ];

        $recentEquipment = Equipment::with('room')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentEquipment'));
    }
}
