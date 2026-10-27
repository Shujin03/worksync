@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Shift Requests</h1>
            <p class="text-sm text-gray-500 mt-1">Track your pending shift changes, swaps, and time-off requests.</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-lg shadow-blue-600/30 transition">
            + New Request
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="divide-y divide-gray-100">
            <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-sm text-gray-900">Shift Swap Request</span>
                        <span class="bg-amber-100 text-amber-700 text-xs px-2.5 py-0.5 rounded-full font-medium">Pending Review</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Requested to swap Friday 2 PM shift with Angela.</p>
                </div>
                <span class="text-xs text-gray-400">Submitted 2 hrs ago</span>
            </div>
            <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-sm text-gray-900">Availability Change</span>
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-2.5 py-0.5 rounded-full font-medium">Approved</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Updated Wednesday evening availability for classes.</p>
                </div>
                <span class="text-xs text-gray-400">Submitted Oct 18</span>
            </div>
        </div>
    </div>
</div>
@endsection