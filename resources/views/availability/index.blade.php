@extends('layouts.worksync')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Weekly Availability</h1>
            <p class="text-sm text-gray-500 mt-0.5">Review your current schedule summary and update your working hours below.</p>
        </div>
        <button type="submit" form="availability-form" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition shadow-sm">
            Save Changes
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- TOP SECTION: Availability Summary Preview (Horizontal Layout) -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
        <div>
            <h3 class="text-base font-bold text-gray-900">Availability Summary</h3>
            <p class="text-xs text-gray-500">Overview of your current weekly schedule settings.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
            @php
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            @endphp

            @foreach($days as $day)
                @php
                    $savedDay = $availabilities[$day] ?? null;
                    $isAvailable = $savedDay ? $savedDay->is_available : true;
                @endphp
                <div class="p-3 rounded-xl border text-xs flex flex-col justify-between {{ $isAvailable ? 'bg-emerald-50/50 border-emerald-200' : 'bg-gray-50 border-gray-200 text-gray-400' }}">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-bold text-gray-800">{{ $day }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $isAvailable ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ $isAvailable ? 'Available' : 'Off' }}
                            </span>
                        </div>
                        @if($isAvailable && $savedDay && $savedDay->start_time && $savedDay->end_time)
                            <div class="text-emerald-700 font-medium mt-1">
                                {{ \Carbon\Carbon::parse($savedDay->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($savedDay->end_time)->format('g:i A') }}
                            </div>
                        @else
                            <div class="text-gray-400 mt-1 italic">No hours set</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- BOTTOM SECTION: Edit & Save Form -->
    <form id="availability-form" action="{{ route('availability.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm divide-y divide-gray-100 overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-200 font-semibold text-gray-700 text-sm">
                Edit Working Hours and Days
            </div>

            @foreach($days as $day)
                @php
                    $savedDay = $availabilities[$day] ?? null;
                    $isAvailable = $savedDay ? $savedDay->is_available : true;
                    $startTime = $savedDay && $savedDay->start_time ? \Carbon\Carbon::parse($savedDay->start_time)->format('H:i') : '08:00';
                    $endTime = $savedDay && $savedDay->end_time ? \Carbon\Carbon::parse($savedDay->end_time)->format('H:i') : '17:00';
                @endphp
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/50 transition">
                    <div class="min-w-[140px]">
                        <h3 class="text-sm font-bold text-gray-900">{{ $day }}</h3>
                        <label class="inline-flex items-center gap-1.5 mt-1 cursor-pointer">
                            <input type="checkbox" name="availability[{{ $day }}][active]" value="1" {{ $isAvailable ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                            <span class="text-xs text-gray-500">Available</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3 flex-wrap">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-semibold text-gray-400 uppercase">From:</span>
                            <input type="time" name="availability[{{ $day }}][start]" value="{{ $startTime }}" class="border-gray-300 rounded-lg text-xs p-2 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        </div>
                        <span class="text-gray-400 font-bold">–</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-semibold text-gray-400 uppercase">To:</span>
                            <input type="time" name="availability[{{ $day }}][end]" value="{{ $endTime }}" class="border-gray-300 rounded-lg text-xs p-2 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition shadow-sm">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection