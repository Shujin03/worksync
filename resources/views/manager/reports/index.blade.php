@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Attendance Reports</h1>
        <p class="text-sm text-gray-500 mt-1">Overview of workforce attendance rates, punctuality, and absences.</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase">Overall Attendance Rate</span>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $attendanceRate }}%</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase">Present / On Time</span>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $presentCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase">Late Arrivals</span>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $lateCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <span class="text-xs font-semibold text-gray-400 uppercase">Absences</span>
            <p class="text-3xl font-bold text-red-600 mt-2">{{ $absentCount }}</p>
        </div>
    </div>

    <!-- Per-Employee Breakdown -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-900">Employee Attendance Summary</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase bg-gray-50">
                        <th class="p-4 whitespace-nowrap">Employee</th>
                        <th class="p-4 whitespace-nowrap">Total Logs</th>
                        <th class="p-4 whitespace-nowrap">Present</th>
                        <th class="p-4 whitespace-nowrap">Late</th>
                        <th class="p-4 whitespace-nowrap">Absent</th>
                        <th class="p-4 whitespace-nowrap text-right">Attendance Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($employees as $emp)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 font-semibold text-gray-900 whitespace-nowrap">{{ $emp->name }}</td>
                            <td class="p-4 whitespace-nowrap">{{ $emp->total_logs }}</td>
                            <td class="p-4 text-emerald-600 font-medium whitespace-nowrap">{{ $emp->present_count }}</td>
                            <td class="p-4 text-amber-600 font-medium whitespace-nowrap">{{ $emp->late_count }}</td>
                            <td class="p-4 text-red-600 font-medium whitespace-nowrap">{{ $emp->absent_count }}</td>
                            <td class="p-4 text-right font-bold text-gray-900 whitespace-nowrap">{{ $emp->rate }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-sm text-gray-500">Walay nakit-an nga empleyado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection