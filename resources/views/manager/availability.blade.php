@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Employee Availabilities</h1>
        <p class="text-sm text-gray-500 mt-0.5">Overview of preferred working hours submitted by team members (defaults to available unless updated).</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 font-semibold uppercase text-xs">
                        <th class="p-4">Employee Name</th>
                        <th class="p-4">Weekly Schedule Breakdown</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-4 font-bold text-gray-900 align-top whitespace-nowrap">
                                {{ $user->name }}
                                <div class="text-xs font-normal text-gray-500">{{ $user->email }}</div>
                            </td>
                            <td class="p-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                        @php
                                            $avail = $user->availabilities->firstWhere('day_of_week', $day);
                                            $isAvail = $avail ? (bool) $avail->is_available : true;
                                            $startFormatted = ($avail && $avail->start_time)
                                                ? \Carbon\Carbon::parse($avail->start_time)->format('g:i A')
                                                : '8:00 AM';
                                            $endFormatted = ($avail && $avail->end_time)
                                                ? \Carbon\Carbon::parse($avail->end_time)->format('g:i A')
                                                : '5:00 PM';
                                        @endphp
                                        <div class="p-3 rounded-xl border text-xs {{ $isAvail ? 'bg-emerald-50/40 border-emerald-200' : 'bg-gray-50 border-gray-200' }}">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="font-bold {{ $isAvail ? 'text-emerald-900' : 'text-gray-500' }}">{{ $day }}</span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $isAvail ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}">
                                                    {{ $isAvail ? 'Available' : 'Off' }}
                                                </span>
                                            </div>
                                            @if($isAvail)
                                                <div class="text-emerald-700 font-medium mt-1">
                                                    {{ $startFormatted }} – {{ $endFormatted }}
                                                    @if(!$avail)
                                                        <span class="text-[10px] text-emerald-600/80 block">Default schedule</span>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="text-gray-400 mt-1 italic">Marked unavailable</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="p-6 text-center text-gray-500">No employee availability records found.</td>
                        </tr>
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection