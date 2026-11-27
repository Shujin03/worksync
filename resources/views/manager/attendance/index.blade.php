@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Attendance Logs</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor employee daily time-in, time-out, and attendance status.</p>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('manager.attendance') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search employee..." 
                class="bg-white border border-gray-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
            <input type="date" name="date" value="{{ $date ?? '' }}" 
                class="bg-white border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
            <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition shadow-sm">
                Filter
            </button>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase bg-gray-50">
                        <th class="p-4 whitespace-nowrap">Employee</th>
                        <th class="p-4 whitespace-nowrap">Date</th>
                        <th class="p-4 whitespace-nowrap">Shift Time</th>
                        <th class="p-4 whitespace-nowrap">Time In</th>
                        <th class="p-4 whitespace-nowrap">Time Out</th>
                        <th class="p-4 whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($records as $record)
                        @php
                            $dateKey = \Carbon\Carbon::parse($record->date)->toDateString();
                            $shift = isset($shiftsByKey) ? $shiftsByKey->get($record->user_id . '_' . $dateKey) : null;
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 font-semibold text-gray-900 whitespace-nowrap">
                                {{ $record->user->name ?? 'Unknown' }}
                            </td>
                            <td class="p-4 text-gray-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}
                            </td>
                            <td class="p-4 text-gray-600 whitespace-nowrap">
                                @if ($shift && $shift->start_time && $shift->end_time)
                                    {{ \Carbon\Carbon::parse($shift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($shift->end_time)->format('g:i A') }}
                                @elseif (!empty($record->shift_time) && $record->shift_time !== 'No Shift Assigned')
                                    {{ $record->shift_time }}
                                @else
                                    <span class="text-gray-400">No shift assigned</span>
                                @endif
                            </td>
                            <td class="p-4 text-gray-600 whitespace-nowrap">
                                {{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '--:--' }}
                            </td>
                            <td class="p-4 text-gray-600 whitespace-nowrap">
                                {{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '--:--' }}
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium inline-block whitespace-nowrap
                                    {{ in_array($record->status, ['Present', 'On Time']) ? 'bg-emerald-100 text-emerald-700' : ($record->status == 'Late' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $record->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-sm text-gray-500">Walay nakit-an nga attendance records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($records->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                {{ $records->appends(['date' => $date, 'search' => $search])->links() }}
            </div>
        @endif
    </div>
</div>
@endsection