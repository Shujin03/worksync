@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Attendance Tracker</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor your time logs, punch-ins, and attendance history.</p>
        </div>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm shadow-lg shadow-emerald-600/30 transition">
            Punch In / Out
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden p-6">
        <h3 class="text-base font-bold text-gray-900 mb-4">Recent Attendance Logs</h3>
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
                <tr>
                    <td class="p-3 font-medium">Oct 21, 2026</td>
                    <td class="p-3">8:00 AM – 4:00 PM</td>
                    <td class="p-3">7:55 AM</td>
                    <td class="p-3">4:02 PM</td>
                    <td class="p-3"><span class="bg-emerald-100 text-emerald-700 text-xs px-2.5 py-1 rounded-full font-semibold">Present</span></td>
                </tr>
                <tr>
                    <td class="p-3 font-medium">Oct 20, 2026</td>
                    <td class="p-3">8:00 AM – 4:00 PM</td>
                    <td class="p-3">7:50 AM</td>
                    <td class="p-3">4:00 PM</td>
                    <td class="p-3"><span class="bg-emerald-100 text-emerald-700 text-xs px-2.5 py-1 rounded-full font-semibold">Present</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection