<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::withCount('equipment')->latest()->get();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('admin.rooms.form', ['room' => new Room(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Room::create($this->validateRoom($request));

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $room->update($this->validateRoom($request, $room));

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully.');
    }

    private function validateRoom(Request $request, ?Room $room = null): array
    {
        $uniqueRule = 'unique:rooms,room_code' . ($room ? ',' . $room->id : '');

        $validated = $request->validate([
            'room_name' => ['required', 'string', 'max:255'],
            'room_code' => ['required', 'string', 'max:50', $uniqueRule],
            'location' => ['nullable', 'string', 'max:255'],
            'pic_name' => ['nullable', 'string', 'max:255'],
            'pic_role' => ['nullable', 'string', 'max:255'],
            'pic_phone' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully.');
    }
}
