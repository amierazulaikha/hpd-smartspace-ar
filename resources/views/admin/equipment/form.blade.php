@extends('layouts.admin')

@section('title', ($equipment->exists ? 'Edit Equipment' : 'Add Equipment') . ' - SmartSpace AR')
@section('header', $equipment->exists ? 'Edit Equipment' : 'Add Equipment')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ $equipment->exists ? route('admin.equipment.update', $equipment) : route('admin.equipment.store') }}" class="space-y-5">
            @csrf
            @if ($equipment->exists)
                @method('PUT')
            @endif

            <div>
                <label for="room_id" class="block text-sm font-medium text-slate-700 mb-1">Room *</label>
                <select id="room_id" name="room_id" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Select a room...</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id', $equipment->room_id) == $room->id ? 'selected' : '' }}>
                            {{ $room->room_name }} ({{ $room->room_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="equipment_name" class="block text-sm font-medium text-slate-700 mb-1">Equipment Name *</label>
                <input type="text" id="equipment_name" name="equipment_name" value="{{ old('equipment_name', $equipment->equipment_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="0" value="{{ old('quantity', $equipment->quantity) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="condition" class="block text-sm font-medium text-slate-700 mb-1">Condition *</label>
                    <select id="condition" name="condition" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @foreach (['Good', 'Under Maintenance', 'Damaged'] as $cond)
                            <option value="{{ $cond }}" {{ old('condition', $equipment->condition) === $cond ? 'selected' : '' }}>
                                {{ $cond }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $equipment->description) }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $equipment->is_active) ? 'checked' : '' }}
                       class="rounded border-slate-300 text-indigo-600">
                <span>Active (visible in AR & API)</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
                    {{ $equipment->exists ? 'Update Equipment' : 'Add Equipment' }}
                </button>
                <a href="{{ route('admin.equipment.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm hover:bg-slate-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
