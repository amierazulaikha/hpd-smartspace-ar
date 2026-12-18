@extends('layouts.admin')

@section('title', ($room->exists ? 'Edit Room' : 'Add Room') . ' - SmartSpace AR')
@section('header', $room->exists ? 'Edit Room' : 'Add Room')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" class="space-y-5">
            @csrf
            @if ($room->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="room_name" class="block text-sm font-medium text-slate-700 mb-1">Room Name *</label>
                    <input type="text" id="room_name" name="room_name" value="{{ old('room_name', $room->room_name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="room_code" class="block text-sm font-medium text-slate-700 mb-1">Room Code *</label>
                    <input type="text" id="room_code" name="room_code" value="{{ old('room_code', $room->room_code) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label for="location" class="block text-sm font-medium text-slate-700 mb-1">Location</label>
                <input type="text" id="location" name="location" value="{{ old('location', $room->location) }}"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="border-t border-slate-200 pt-4">
                <h2 class="text-sm font-semibold text-slate-800 mb-3">Person In Charge (PIC)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="pic_name" class="block text-sm font-medium text-slate-700 mb-1">PIC Name</label>
                        <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name', $room->pic_name) }}"
                               placeholder="e.g. Saifulhisham bin Jumelan"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="pic_role" class="block text-sm font-medium text-slate-700 mb-1">Jawatan / Role</label>
                        <input type="text" id="pic_role" name="pic_role" value="{{ old('pic_role', $room->pic_role) }}"
                               placeholder="e.g. Penolong Pegawai Teknologi Maklumat"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="pic_phone" class="block text-sm font-medium text-slate-700 mb-1">No. Telefon / Extension</label>
                        <input type="text" id="pic_phone" name="pic_phone" value="{{ old('pic_phone', $room->pic_phone) }}"
                               placeholder="e.g. 06-6487333 / 528"
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $room->description) }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $room->is_active) ? 'checked' : '' }}
                       class="rounded border-slate-300 text-indigo-600">
                <span>Active (visible in AR & API)</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
                    {{ $room->exists ? 'Update Room' : 'Create Room' }}
                </button>
                <a href="{{ route('admin.rooms.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm hover:bg-slate-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
