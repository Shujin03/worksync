@extends('layouts.worksync')

@section('content')
<div class="space-y-6">
    <!-- Header & Date Navigation -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Crew Master Schedule Matrix</h1>
            <p class="text-sm text-gray-500">Complete branch operational schedule and station assignments.</p>
        </div>
        
        <!-- Week Navigator -->
        @php
            $currentRoute = request()->routeIs('manager.*') ? 'manager.master-schedule' : 'team.schedule';
        @endphp
        <div class="flex items-center gap-3">
            <a href="{{ route($currentRoute, ['date' => $startDate->copy()->subWeek()->toDateString()]) }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                &larr; Prev Week
            </a>
            <span class="text-sm font-semibold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg">
                {{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}
            </span>
            <a href="{{ route($currentRoute, ['date' => $startDate->copy()->addWeek()->toDateString()]) }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                Next Week &rarr;
            </a>
        </div>
    </div>

    <!-- Master Grid Table Container -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto max-h-[70vh]">
            <table class="w-full border-collapse text-left text-xs">
                <thead class="bg-[#0a1128] text-white sticky top-0 z-20">
                    <tr>
                        <th class="p-3 border-r border-blue-900/50 sticky left-0 bg-[#0a1128] z-30 w-36 uppercase tracking-wider font-bold">Station</th>
                        <th class="p-3 border-r border-blue-900/50 sticky left-36 bg-[#0a1128] z-35 w-48 uppercase tracking-wider font-bold shadow-r">Crew Name</th>
                        
                        <!-- 7 Days Columns (Mon - Sun) -->
                        @php
                            $period = Carbon\CarbonPeriod::create($startDate, $endDate);
                        @endphp
                        @foreach ($period as $date)
                            <th class="p-3 text-center border-r border-blue-900/50 min-w-[120px]">
                                <div class="font-bold">{{ strtoupper($date->format('D')) }}</div>
                                <div class="text-[11px] text-gray-300 font-normal">{{ $date->format('M d') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($employees as $employee)
                        <tr class="hover:bg-blue-50/50 transition">
                            <!-- Station Column (Sticky Left 1) -->
                            <td class="p-3 border-r border-gray-200 bg-gray-50 font-semibold text-gray-700 sticky left-0 z-10 w-36 truncate">
                                {{ $employee->position ?? 'General Staff' }}
                            </td>
                            <!-- Name Column (Sticky Left 2) -->
                            <td class="p-3 border-r border-gray-200 bg-white font-medium text-gray-900 sticky left-36 z-10 w-48 truncate shadow-r">
                                {{ $employee->name }}
                            </td>

                            <!-- Daily Shift Cells -->
                            @foreach ($period as $date)
                                @php
                                    $key = $employee->id . '_' . $date->toDateString();
                                    $dayShift = isset($shifts[$key]) ? $shifts[$key]->first() : null;
                                @endphp
                                <td class="p-2 text-center border-r border-gray-200 min-w-[120px]">
                                    @if ($dayShift)
                                        @php
                                            $isRestDay = in_array(strtolower($dayShift->status), ['rd', 'rest day', 'off']);
                                            $isAwol = str_contains(strtolower($dayShift->status), 'awol');
                                        @endphp
                                        <div class="py-1.5 px-2 rounded-lg font-bold text-[11px] tracking-tight shadow-xs
                                            {{ $isRestDay ? 'bg-red-500 text-white' : ($isAwol ? 'bg-pink-500 text-white' : 'bg-amber-100 text-amber-900 border border-amber-300') }}">
                                            @if($dayShift->start_time && $dayShift->end_time)
                                                {{ \Carbon\Carbon::parse($dayShift->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($dayShift->end_time)->format('g:i A') }}
                                            @else
                                                {{ $dayShift->status }}
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-300 italic text-[11px]">-</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-6 text-center text-gray-500">No employees found in the system.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection