<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $rooms = Room::orderBy('room_name')->get();

        $equipment = Equipment::with('room')
            ->when($request->filled('room_id'), fn ($q) => $q->where('room_id', $request->integer('room_id')))
            ->latest()
            ->get();

        return view('admin.equipment.index', compact('equipment', 'rooms'));
    }

    public function create(): View
    {
        $rooms = Room::orderBy('room_name')->get();
        $equipment = new Equipment(['is_active' => true, 'quantity' => 1, 'condition' => 'Good']);

        return view('admin.equipment.form', compact('equipment', 'rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'equipment_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'in:Good,Under Maintenance,Damaged'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Equipment::create($validated);

        return redirect()->route('admin.equipment.index')->with('success', 'Equipment added successfully.');
    }

    public function edit(Equipment $equipment): View
    {
        $rooms = Room::orderBy('room_name')->get();

        return view('admin.equipment.form', compact('equipment', 'rooms'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'equipment_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'in:Good,Under Maintenance,Damaged'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $equipment->update($validated);

        return redirect()->route('admin.equipment.index')->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $equipment->delete();

        return redirect()->route('admin.equipment.index')->with('success', 'Equipment deleted successfully.');
    }
}
