@extends('layouts.admin')

@section('title', 'Dashboard - SmartSpace AR')
@section('header', 'Admin Dashboard')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Total Rooms</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_rooms'] }}</div>
            <div class="mt-1 text-xs text-emerald-600">{{ $stats['active_rooms'] }} active</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Equipment Types</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_equipment'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['total_quantity'] }} total units</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Good Condition</div>
            <div class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['good_count'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Ready for use</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-slate-500">Needs Attention</div>
            <div class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['maintenance_count'] + $stats['damaged_count'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['maintenance_count'] }} maintenance, {{ $stats['damaged_count'] }} damaged</div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Recently Added Equipment</h2>
            <a href="{{ route('admin.equipment.create') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">+ Add Equipment</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-medium">Equipment</th>
                        <th class="px-6 py-3 font-medium">Room</th>
                        <th class="px-6 py-3 font-medium">Qty</th>
                        <th class="px-6 py-3 font-medium">Condition</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($recentEquipment as $item)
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">No equipment recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
