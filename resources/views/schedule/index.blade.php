@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Schedule</h1>
            <p class="text-sm text-gray-500 mt-1">Review your confirmed shifts and assigned stations for this week.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-3 py-1.5 rounded-xl">
                {{ now()->startOfWeek()->format('M d') }} - {{ now()->endOfWeek()->format('M d') }}
            </span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 font-semibold text-sm text-gray-800 bg-gray-50">Assigned Weekly Shifts</div>
        <div class="divide-y divide-gray-100">
            @forelse ($upcomingShifts as $shift)
                @php
                    $isPast = \Carbon\Carbon::parse($shift->date)->isPast() && !\Carbon\Carbon::parse($shift->date)->isToday();
                @endphp
                <div class="p-4 flex items-center justify-between {{ $isPast ? 'hover:bg-gray-50' : 'bg-blue-50/50 hover:bg-blue-50' }} transition">
                    <div class="flex items-center gap-4">
                        <div class="{{ $isPast ? 'bg-blue-50 text-blue-600' : 'bg-blue-600 text-white' }} font-bold px-3 py-2 rounded-xl text-center min-w-[70px]">
                            <div class="text-xs uppercase">{{ \Carbon\Carbon::parse($shift->date)->format('D') }}</div>
                            <div class="text-sm">{{ \Carbon\Carbon::parse($shift->date)->format('M d') }}</div>
                        </div>
                        <div>
                            <div class="font-semibold text-sm text-gray-900">
                                {{ $shift->shift_type ?? 'Dining Station' }} – {{ $shift->branch ?? 'North Branch' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($shift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($shift->end_time)->format('g:i A') }}
                            </div>
                        </div>
                    </div>
                    @if ($isPast)
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full font-semibold">Completed</span>
                    @else
                        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-semibold">Upcoming</span>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-sm text-gray-500">
                    Wala pa kay naka-assign nga schedule karong panahona.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection