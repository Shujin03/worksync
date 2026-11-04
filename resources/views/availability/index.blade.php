@extends('layouts.worksync')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Weekly Availability</h1>
            <p class="text-sm text-gray-500 mt-0.5">Set your exact time availability for each day for a clearer schedule.</p>
        </div>
        <button type="submit" form="availability-form" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition shadow-sm">
            Save Changes
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Availability Form with Specific Times -->
    <form id="availability-form" action="#" method="POST" class="space-y-4">
        @csrf

        @php
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        @endphp

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm divide-y divide-gray-100 overflow-hidden">
            @foreach($days as $day)
                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-gray-50/50 transition">
                    <!-- Day Name & Active Toggle -->
                    <div class="min-w-[140px] flex items-center justify-between md:block">
                        <h3 class="text-base font-bold text-gray-900">{{ $day }}</h3>
                        <label class="inline-flex items-center gap-1.5 md:mt-1 cursor-pointer">
                            <input type="checkbox" name="availability[{{ $day }}][active]" value="1" checked class="rounded text-blue-600 focus:ring-blue-500">
                            <span class="text-xs text-gray-500 font-medium">Available</span>
                        </label>
                    </div>

                    <!-- Time Range Inputs -->
                    <div class="flex items-center gap-3 flex-wrap">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-gray-400 uppercase">From:</span>
                            <input type="time" name="availability[{{ $day }}][start]" value="08:00" class="border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        </div>
                        <span class="text-gray-400 font-bold">–</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-gray-400 uppercase">To:</span>
                            <input type="time" name="availability[{{ $day }}][end]" value="17:00" class="border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </form>
</div>
@endsection