@extends('layouts.admin')

@section('title', 'Rooms - SmartSpace AR')
@section('header', 'Room Management')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <p class="text-sm text-slate-600">Manage HPD rooms and their AR room codes.</p>
        <a href="{{ route('admin.rooms.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
            + Add Room
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-medium">Code</th>
                        <th class="px-6 py-3 font-medium">Room Name</th>
                        <th class="px-6 py-3 font-medium">PIC</th>
                        <th class="px-6 py-3 font-medium">Equipment</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($rooms as $room)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-mono text-xs font-semibold text-indigo-600">{{ $room->room_code }}</td>
                            <td class="px-6 py-3.5 font-medium text-slate-900">
                                <div>{{ $room->room_name }}</div>
                                <div class="text-xs text-slate-500 font-normal">{{ $room->location ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">
                                <div>{{ $room->pic_name ?? '-' }}</div>
                                @if ($room->pic_phone)
                                    <div class="text-xs text-slate-500">{{ $room->pic_phone }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $room->equipment_count }} items</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $room->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $room->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-3">
                                <a href="{{ url('/ar/' . $room->room_code) }}" target="_blank" class="text-slate-500 hover:text-slate-800">AR</a>
                                <a href="{{ route('admin.rooms.edit', $room) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>
                                <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('Delete this room and all its equipment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">No rooms found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
