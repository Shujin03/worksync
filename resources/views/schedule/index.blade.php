@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Schedule</h1>
            <p class="text-sm text-gray-500">Review your confirmed shifts and assigned stations for this week.</p>
        </div>
    </div>

    <!-- Assigned Weekly Shifts List -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
        <h3 class="text-base font-bold text-gray-900 mb-4">Assigned Weekly Shifts</h3>
        
        @forelse($upcomingShifts as $shift)
            @php
                $shiftDate = \Carbon\Carbon::parse($shift->date);
                $dayOfWeek = $shiftDate->format('D');
                $fullDayName = $shiftDate->format('l');
                $dayNumber = $shiftDate->format('d');
            @endphp
            <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-600 text-white p-3 rounded-xl font-bold text-center min-w-[65px]">
                        <div class="text-xs uppercase">{{ $dayOfWeek }}</div>
                        <div class="text-lg leading-none mt-0.5">{{ $dayNumber }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-0.5">{{ $fullDayName }}</div>
                        <!-- Gidugangan nato dinhi ang Station Badge -->
                        <div class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            <span>{{ $shift->shift_type }} — North Branch</span>
                            <span class="bg-blue-600 text-white text-[11px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">
                                {{ $shift->station }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-600 mt-1">
                            {{ \Carbon\Carbon::parse($shift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($shift->end_time)->format('g:i A') }}
                        </p>
                    </div>
                </div>
                
                <div>
                    <span class="font-semibold text-xs px-3 py-1 rounded-full 
                        {{ $shift->status == 'Completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $shift->status ?? 'Upcoming' }}
                    </span>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-500 text-center py-4">No scheduled shifts found for you.</p>
        @endforelse
    </div>
</div>
@endsection