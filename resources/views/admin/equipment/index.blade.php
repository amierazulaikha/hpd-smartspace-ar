@extends('layouts.admin')

@section('title', 'Equipment - SmartSpace AR')
@section('header', 'Equipment Management')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <form method="GET" action="{{ route('admin.equipment.index') }}" class="flex items-center gap-2">
            <select name="room_id" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">All Rooms</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" {{ request('room_id') == $room->id ? 'selected' : '' }}>
                        {{ $room->room_name }} ({{ $room->room_code }})
                    </option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('admin.equipment.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
            + Add Equipment
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-medium">Equipment Name</th>
                        <th class="px-6 py-3 font-medium">Room</th>
                        <th class="px-6 py-3 font-medium">Quantity</th>
                        <th class="px-6 py-3 font-medium">Condition</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($equipment as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-medium text-slate-900">{{ $item->equipment_name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $item->room->room_name ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $item->quantity }}</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $item->condition === 'Good' ? 'bg-emerald-100 text-emerald-700' : ($item->condition === 'Under Maintenance' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $item->condition }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-3">
                                <a href="{{ route('admin.equipment.edit', $item) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>
                                <form method="POST" action="{{ route('admin.equipment.destroy', $item) }}" class="inline" onsubmit="return confirm('Delete this equipment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">No equipment found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
