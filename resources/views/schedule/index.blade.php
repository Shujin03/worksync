@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Schedule</h1>
            <p class="text-sm text-gray-500 mt-1">Review your confirmed shifts and assigned stations for this week.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-3 py-1.5 rounded-xl">Week of Oct 22 - Oct 28</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 font-semibold text-sm text-gray-800 bg-gray-50">Assigned Weekly Shifts</div>
        <div class="divide-y divide-gray-100">
            <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-50 text-blue-600 font-bold px-3 py-2 rounded-xl text-center min-w-[70px]">
                        <div class="text-xs">MON</div>
                        <div class="text-sm">Oct 20</div>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-gray-900">Dining Station – North Branch</div>
                        <div class="text-xs text-gray-500">8:00 AM – 4:00 PM (8 hrs)</div>
                    </div>
                </div>
                <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full font-semibold">Completed</span>
            </div>
            <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-50 text-blue-600 font-bold px-3 py-2 rounded-xl text-center min-w-[70px]">
                        <div class="text-xs">TUE</div>
                        <div class="text-sm">Oct 21</div>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-gray-900">Dining Station – North Branch</div>
                        <div class="text-xs text-gray-500">8:00 AM – 4:00 PM (8 hrs)</div>
                    </div>
                </div>
                <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full font-semibold">Completed</span>
            </div>
            <div class="p-4 flex items-center justify-between bg-blue-50/50 hover:bg-blue-50 transition">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-600 text-white font-bold px-3 py-2 rounded-xl text-center min-w-[70px]">
                        <div class="text-xs">FRI</div>
                        <div class="text-sm">Oct 24</div>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-gray-900">Dining Station – North Branch</div>
                        <div class="text-xs text-gray-500">2:00 PM – 10:00 PM (8 hrs)</div>
                    </div>
                </div>
                <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-semibold">Upcoming</span>
            </div>
        </div>
    </div>
</div>
@endsection