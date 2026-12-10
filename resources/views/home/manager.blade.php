@extends('layouts.worksync')

@section('content')
<div class="w-full max-w-full 2xl:max-w-[1680px] mx-auto space-y-4 sm:space-y-6 2xl:space-y-7">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 2xl:p-8 text-white shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl 2xl:text-3xl font-bold tracking-tight">Good morning, {{ Auth::user()->name }}</h1>
            <p class="text-xs sm:text-sm 2xl:text-base text-slate-300 mt-1">Here's your workforce overview for today, {{ now()->format('l, F j, Y') }}.</p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('manager.schedules') }}" class="w-full md:w-auto justify-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 2xl:px-6 2xl:py-3 rounded-xl text-sm transition shadow-sm inline-flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create Shift
            </a>
        </div>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 2xl:gap-6">
        <!-- Employees Today -->
        <div class="bg-white p-5 2xl:p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between space-y-2 min-w-0">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Employees Active</div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-3xl 2xl:text-4xl font-bold text-gray-900">{{ $totalEmployees }}</span>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full whitespace-nowrap">Registered</span>
            </div>
            <p class="text-xs text-gray-500">Total active team members</p>
        </div>

        <!-- Scheduled Shifts -->
        <div class="bg-white p-5 2xl:p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between space-y-2 min-w-0">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Scheduled Shifts</div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-3xl 2xl:text-4xl font-bold text-gray-900">{{ $scheduledShiftsCount }}</span>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full whitespace-nowrap">Today</span>
            </div>
            <p class="text-xs text-gray-500">Assigned shifts for today</p>
        </div>

        <!-- Attendance Rate -->
        <div class="bg-white p-5 2xl:p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between space-y-2 min-w-0">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Attendance Rate</div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-3xl 2xl:text-4xl font-bold text-gray-900">{{ number_format($attendanceRate ?? 0, 1) }}%</span>
                @php $rateDiff = $attendanceRateDiff ?? null; @endphp
                @if(is_null($rateDiff))
                    <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full whitespace-nowrap">No logs this week</span>
                @elseif($rateDiff > 0)
                    <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full whitespace-nowrap">+{{ number_format($rateDiff, 1) }}% vs last week</span>
                @elseif($rateDiff < 0)
                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full whitespace-nowrap">{{ number_format($rateDiff, 1) }}% vs last week</span>
                @else
                    <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full whitespace-nowrap">0.0% vs last week</span>
                @endif
            </div>
            <p class="text-xs text-gray-500">Based on recent time logs</p>
        </div>

        <!-- Pending Requests -->
        <div class="bg-white p-5 2xl:p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between space-y-3 min-w-0">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pending Requests</div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-3xl 2xl:text-4xl font-bold text-gray-900">{{ $pendingRequestsCount }}</span>
                <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full whitespace-nowrap">Requires attention</span>
            </div>
            <div>
                <a href="{{ route('manager.requests') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl text-xs transition shadow-sm whitespace-nowrap">
                    Review requests &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Today's Schedule Table Section -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-5 2xl:p-6 border-b border-gray-100 flex flex-col md:flex-row md:justify-between md:items-center gap-3">
            <div class="min-w-0">
                <h3 class="text-base 2xl:text-lg font-bold text-gray-900">Today's Schedule</h3>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Overview of shifts assigned for today.</p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('manager.master-schedule') }}" class="w-full md:w-auto justify-center inline-flex items-center gap-1.5 px-4 py-2 2xl:px-5 2xl:py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-xs sm:text-sm transition shadow-sm whitespace-nowrap">
                    View full schedule &rarr;
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-200 text-gray-500 uppercase text-[11px] font-semibold tracking-wider">
                        <th class="p-4 2xl:px-6">Employee</th>
                        <th class="p-4 2xl:px-6">Shift Time</th>
                        <th class="p-4 2xl:px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($todaysSchedule as $shift)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4 2xl:px-6 font-bold text-gray-900 whitespace-nowrap">
                                {{ $shift->user->name ?? 'Unassigned' }}
                                <div class="text-xs font-normal text-gray-500">{{ $shift->user->email ?? '' }}</div>
                            </td>
                            <td class="p-4 2xl:px-6 text-gray-700 font-medium whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($shift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($shift->end_time)->format('g:i A') }}
                            </td>
                            <td class="p-4 2xl:px-6 whitespace-nowrap">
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
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection