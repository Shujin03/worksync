@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-4 sm:space-y-6 min-w-0">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-[#0a1128] to-blue-900 text-white p-4 sm:p-6 rounded-2xl shadow-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl font-bold break-words">Welcome back, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-blue-200 text-xs sm:text-sm mt-1">Here is what's happening at {{ session('active_branch', auth()->user()->branch ?? 'North Branch') }} today.</p>
        </div>
        <div class="sm:text-right shrink-0">
            <div class="text-xs text-blue-300">Current Shift Status</div>
            @php
                $statusLabel = $currentShiftStatus ?? null;

                if (! $statusLabel) {
                    if (isset($activeAttendance) && $activeAttendance) {
                        $statusLabel = ($activeAttendance->status === 'Late')
                            ? 'Active (Late)'
                            : 'Active & On Time';
                    } elseif (isset($todayShift) && $todayShift) {
                        $statusLabel = 'Scheduled Today';
                    } elseif (isset($nextShift) && $nextShift) {
                        $statusLabel = 'Upcoming Shift';
                    } else {
                        $statusLabel = 'No Shift Assigned';
                    }
                }

                $isActiveGood = in_array($statusLabel, [
                    'Active & On Time',
                    'Scheduled Today',
                    'Scheduled Today (Upcoming)',
                    'Upcoming Shift',
                    'Confirmed',
                ]);
                $isLate = str_contains($statusLabel, 'Late');
            @endphp

            @if ($isActiveGood)
                <span class="inline-block text-xs sm:text-sm font-semibold bg-emerald-500/20 text-emerald-300 px-3 py-1 rounded-full mt-1 border border-emerald-500/30">
                    {{ $statusLabel }}
                </span>
            @elseif ($isLate)
                <span class="inline-block text-xs sm:text-sm font-semibold bg-amber-500/20 text-amber-300 px-3 py-1 rounded-full mt-1 border border-amber-500/30">
                    {{ $statusLabel }}
                </span>
            @else
                <span class="inline-block text-xs sm:text-sm font-semibold bg-slate-500/30 text-slate-200 px-3 py-1 rounded-full mt-1 border border-slate-400/30">
                    {{ $statusLabel }}
                </span>
            @endif
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm min-w-0">
            <div class="text-xs text-gray-500 font-medium">Scheduled Hours</div>
            <div class="text-2xl font-bold text-gray-900 mt-1">
                {{ number_format($scheduledHours ?? 0, 1) }} hrs
            </div>
            @php $hoursDiff = $scheduledHoursDiff ?? 0; @endphp
            @if($hoursDiff > 0)
                <div class="text-xs text-emerald-600 font-medium mt-1">
                    &uarr; +{{ number_format($hoursDiff, 1) }} hrs vs last week
                </div>
            @elseif($hoursDiff < 0)
                <div class="text-xs text-amber-600 font-medium mt-1">
                    &darr; {{ number_format($hoursDiff, 1) }} hrs vs last week
                </div>
            @else
                <div class="text-xs text-gray-400 font-medium mt-1">
                    Based on assigned shifts
                </div>
            @endif
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm min-w-0">
            <span class="text-xs font-semibold text-gray-400 uppercase block">Pending Requests</span>
            <p class="text-2xl sm:text-3xl font-bold text-amber-600 mt-1.5">{{ $pendingRequestsCount ?? 0 }}</p>
            <span class="text-xs text-gray-500">Awaiting manager approval</span>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm min-w-0">
            <div class="text-xs text-gray-500 font-medium">Attendance Rate</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($attendanceRate ?? 0, 1) }}%</div>
            <div class="text-xs text-gray-400 font-medium mt-1">Last 30 days</div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm min-w-0">
            <span class="text-xs text-gray-500 uppercase block">Upcoming Shifts</span>
            <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $shiftCount ?? 0 }} Shifts</h3>
            <p class="text-xs text-gray-400 mt-1">This week</p>
        </div>
    </div>

    <!-- Next Shift Card & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-2xl border border-gray-200 shadow-sm min-w-0">
            <h3 class="text-base font-bold text-gray-900 mb-4">Your Next Shift</h3>

            @if(isset($nextShift) && $nextShift)
                @php
                    $nextStart = \Carbon\Carbon::parse($nextShift->date . ' ' . $nextShift->start_time);
                    $nextEnd = \Carbon\Carbon::parse($nextShift->date . ' ' . $nextShift->end_time);
                    if ($nextEnd->lte($nextStart)) {
                        $nextEnd->addDay();
                    }
                    $nextHours = round($nextStart->diffInMinutes($nextEnd) / 60, 1);
                @endphp
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <div class="bg-blue-600 text-white p-3 rounded-xl font-bold text-center min-w-[60px] shrink-0">
                            <div class="text-xs uppercase">{{ \Carbon\Carbon::parse($nextShift->date)->format('D') }}</div>
                            <div class="text-lg">{{ \Carbon\Carbon::parse($nextShift->date)->format('d') }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-gray-900 truncate">{{ $nextShift->station }}</div>
                            <p class="text-xs text-gray-600 mt-0.5">
                                {{ \Carbon\Carbon::parse($nextShift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($nextShift->end_time)->format('g:i A') }}
                                ({{ $nextHours }} hrs)
                            </p>
                        </div>
                    </div>
                    <span class="bg-emerald-100 text-emerald-700 font-semibold text-xs px-3 py-1 rounded-full self-start sm:self-center shrink-0">
                        {{ $nextShift->status ?? 'Confirmed' }}
                    </span>
                </div>
            @else
                <div class="text-center py-6 text-gray-500 text-sm">
                    No upcoming shifts assigned yet.
                </div>
            @endif
        </div>

        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between min-w-0">
            <div>
                <h3 class="text-base font-bold text-gray-900 mb-3">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('availability') }}" class="block w-full text-left px-4 py-2.5 bg-gray-50 hover:bg-blue-50 hover:text-blue-600 rounded-xl text-sm font-medium transition">Update Availability</a>
                    <a href="{{ route('requests') }}" class="block w-full text-left px-4 py-2.5 bg-gray-50 hover:bg-blue-50 hover:text-blue-600 rounded-xl text-sm font-medium transition">Submit Shift Request</a>
                    <a href="{{ route('schedule') }}" class="block w-full text-left px-4 py-2.5 bg-gray-50 hover:bg-blue-50 hover:text-blue-600 rounded-xl text-sm font-medium transition">View Full Schedule</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection