@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-[#0a1128] to-blue-900 text-white p-6 rounded-2xl shadow-lg flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-blue-200 text-sm mt-1">Here is what's happening at North Branch today.</p>
        </div>
        <div class="hidden md:block text-right">
            <div class="text-xs text-blue-300">Current Shift Status</div>
            <div class="text-sm font-semibold bg-emerald-500/20 text-emerald-300 px-3 py-1 rounded-full mt-1 border border-emerald-500/30">Active & On Time</div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Scheduled Hours</div>
            <div class="text-2xl font-bold text-gray-900 mt-1">38.5 hrs</div>
            <div class="text-xs text-emerald-600 font-medium mt-1">↑ +2.5 hrs vs last week</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Pending Requests</div>
            <div class="text-2xl font-bold text-blue-600 mt-1">{{ $pendingShiftCount ?? 0 }}</div>
            <div class="text-xs text-gray-400 font-medium mt-1">Awaiting manager approval</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Attendance Rate</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">98.4%</div>
            <div class="text-xs text-gray-400 font-medium mt-1">Last 30 days</div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase">Upcoming Shifts</span>
            <h3 class="text-2xl font-bold text-gray-900">{{ $shiftCount ?? 0 }} Shifts</h3>
            <p class="text-xs text-gray-400">This week</p>
        </div>
    </div>

    <!-- Next Shift Card & Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4">Your Next Shift</h3>
            
            @if(isset($nextShift) && $nextShift)
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-600 text-white p-3 rounded-xl font-bold text-center min-w-[60px]">
                            <div class="text-xs uppercase">{{ \Carbon\Carbon::parse($nextShift->date)->format('D') }}</div>
                            <div class="text-lg">{{ \Carbon\Carbon::parse($nextShift->date)->format('d') }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-gray-900">{{ $nextShift->station }}</div>
                            <p class="text-xs text-gray-600 mt-0.5">
                                {{ \Carbon\Carbon::parse($nextShift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($nextShift->end_time)->format('g:i A') }} 
                                ({{ \Carbon\Carbon::parse($nextShift->start_time)->diffInHours(\Carbon\Carbon::parse($nextShift->end_time)) }} hrs)
                            </p>
                        </div>
                    </div>
                    <span class="bg-emerald-100 text-emerald-700 font-semibold text-xs px-3 py-1 rounded-full">
                        {{ $nextShift->status ?? 'Confirmed' }}
                    </span>
                </div>
            @else
                <div class="text-center py-6 text-gray-500 text-sm">
                    No upcoming shifts assigned yet.
                </div>
            @endif
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between">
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