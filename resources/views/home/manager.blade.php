@extends('layouts.worksync')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold">Good morning, {{ Auth::user()->name }}</h1>
            <p class="text-sm text-slate-300 mt-1">Here's your workforce overview for today, {{ now()->format('l, F j, Y') }}.</p>
        </div>
        <a href="{{ route('manager.schedules') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition shadow-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Shift
        </a>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Employees Today -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-2">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Employees Active</div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-bold text-gray-900">{{ $totalEmployees }}</span>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Registered</span>
            </div>
            <p class="text-xs text-gray-500">Total active team members</p>
        </div>

        <!-- Scheduled Shifts -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-2">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Scheduled Shifts</div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-bold text-gray-900">{{ $scheduledShiftsCount }}</span>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full">Today</span>
            </div>
            <p class="text-xs text-gray-500">Assigned shifts for today</p>
        </div>

        <!-- Attendance Rate -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-2">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Attendance Rate</div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-bold text-gray-900">98.4%</span>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">+2.4% vs last week</span>
            </div>
            <p class="text-xs text-gray-500">Based on recent time logs</p>
        </div>

        <!-- Pending Requests -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-3">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pending Requests</div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-bold text-gray-900">{{ $pendingRequestsCount }}</span>
                <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">Requires attention</span>
            </div>
            <!-- Solid Amber Button -->
            <div>
                <a href="{{ route('manager.requests') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl text-xs transition shadow-sm">
                    Review requests &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Today's Schedule Table Section -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="text-base font-bold text-gray-900">Today's Schedule</h3>
                <p class="text-xs text-gray-500 mt-0.5">Overview of shifts assigned for today.</p>
            </div>
            <!-- Solid Blue Button para sa View full schedule -->
            <a href="{{ route('manager.master-schedule') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-xs transition shadow-sm">
                View full schedule &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-200 text-gray-500 uppercase text-[11px] font-semibold tracking-wider">
                        <th class="p-4">Employee</th>
                        <th class="p-4">Shift Time</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($todaysSchedule as $shift)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-4 font-bold text-gray-900 whitespace-nowrap">
                                {{ $shift->user->name ?? 'Unassigned' }}
                                <div class="text-xs font-normal text-gray-500">{{ $shift->user->email ?? '' }}</div>
                            </td>
                            <td class="p-4 text-gray-700 font-medium whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($shift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($shift->end_time)->format('g:i A') }}
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                    Confirmed
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-8 text-center text-gray-500 text-sm">
                                No shifts scheduled for today.
                            </td>
                        </tr>
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection