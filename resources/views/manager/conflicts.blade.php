@extends('layouts.worksync')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Schedule Conflicts</h1>
            <p class="text-sm text-gray-500 mt-0.5">Review shifts that overlap with school schedules or unavailable employee hours.</p>
        </div>
    </div>

    <!-- Conflicts List -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 font-semibold uppercase text-xs">
                        <th class="p-4">Employee</th>
                        <th class="p-4">Shift Date & Time</th>
                        <th class="p-4">Conflict Issue</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($conflicts as $conflict)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-4 font-bold text-gray-900 whitespace-nowrap">
                                {{ $conflict['user']->name }}
                                <div class="text-xs font-normal text-gray-500">{{ $conflict['user']->email }}</div>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <div class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($conflict['shift']->date)->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($conflict['shift']->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($conflict['shift']->end_time)->format('g:i A') }}
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    {{ $conflict['conflict_type'] }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">{{ $conflict['details'] }}</div>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <a href="{{ route('manager.schedules') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded-xl text-xs transition">
                                    Change Shift
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-gray-500 text-sm">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="font-medium text-gray-800">No schedule conflicts detected!</p>
                                    <p class="text-xs text-gray-400">All assigned shifts fit comfortably within employee availability and school schedules.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection