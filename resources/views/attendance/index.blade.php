@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Attendance Tracker</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor your time logs, punch-ins, and attendance history.</p>
        </div>

        @php
            $hasOpenPunch = $todayRecord && is_null($todayRecord->time_out);
            $hasCompletedToday = $todayRecord && !is_null($todayRecord->time_out);
        @endphp

        @if ($hasCompletedToday)
            <span
                style="background-color: #e2e8f0; color: #1e293b; border: 1px solid #cbd5e1;"
                class="inline-flex items-center font-semibold px-5 py-2.5 rounded-xl text-sm"
            >
                Completed Today
            </span>
        @elseif ($hasOpenPunch)
            <form method="POST" action="{{ route('attendance.punch') }}">
                @csrf
                <button
                    type="submit"
                    style="background-color: #d97706; color: #ffffff;"
                    class="font-semibold px-5 py-2.5 rounded-xl text-sm shadow transition cursor-pointer"
                >
                    Clock Out Now
                </button>
            </form>
        @elseif (! $todayShift)
            <span
                style="background-color: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;"
                class="inline-flex items-center font-semibold px-5 py-2.5 rounded-xl text-sm cursor-not-allowed"
            >
                No Shift Assigned Today
            </span>
        @else
            <form method="POST" action="{{ route('attendance.punch') }}">
                @csrf
                <button
                    type="submit"
                    style="background-color: #059669; color: #ffffff;"
                    class="font-semibold px-5 py-2.5 rounded-xl text-sm shadow transition cursor-pointer"
                >
                    Clock In Now
                </button>
            </form>
        @endif
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if (session('info'))
        <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('info') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden p-6">
        <h3 class="text-base font-bold text-gray-900 mb-4">Recent Attendance Logs</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase bg-gray-50">
                        <th class="p-3">Date</th>
                        <th class="p-3">Shift Time</th>
                        <th class="p-3">Time In</th>
                        <th class="p-3">Time Out</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($records as $record)
                        @php
                            $shiftForDay = $shiftsByDate->get(\Carbon\Carbon::parse($record->date)->toDateString());
                        @endphp
                        <tr>
                            <td class="p-3 font-medium whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                @if ($shiftForDay && $shiftForDay->start_time && $shiftForDay->end_time)
                                    {{ \Carbon\Carbon::parse($shiftForDay->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($shiftForDay->end_time)->format('g:i A') }}
                                @else
                                    <span class="text-gray-400">No shift assigned</span>
                                @endif
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                {{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('g:i A') : '—' }}
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                {{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('g:i A') : '—' }}
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                @php
                                    $badgeClass = match($record->status) {
                                        'Present', 'On Time' => 'bg-emerald-100 text-emerald-700',
                                        'Late' => 'bg-amber-100 text-amber-700',
                                        'Absent' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span class="{{ $badgeClass }} text-xs px-2.5 py-1 rounded-full font-semibold">
                                    {{ $record->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-sm text-gray-500">
                                No attendance logs yet. Click <strong>Clock In Now</strong> to record your time in.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection