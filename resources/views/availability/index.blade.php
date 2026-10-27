@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto" x-data="availabilityManager()">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Weekly Availability</h1>
            <p class="text-sm text-gray-500 mt-1">Click on any time slot to cycle through your preferred working hours.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="saveAvailability()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-lg shadow-blue-600/30 transition">
                Save Changes
            </button>
        </div>
    </div>

    <!-- Legend Bar -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="text-sm font-semibold text-gray-700">Availability Legend (Click to cycle):</div>
        <div class="flex items-center gap-4 text-xs font-medium">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Morning (8 AM - 1 PM)</div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Afternoon (1 PM - 6 PM)</div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-indigo-600"></span> Evening (6 PM - 11 PM)</div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-gray-200"></span> Unavailable</div>
        </div>
    </div>

    <!-- Interactive Grid Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="grid grid-cols-8 divide-x divide-gray-200 border-b border-gray-200 bg-gray-50 text-xs font-bold text-gray-600 text-center py-3">
            <div>Time Slot</div>
            <div>Monday</div>
            <div>Tuesday</div>
            <div>Wednesday</div>
            <div>Thursday</div>
            <div>Friday</div>
            <div>Saturday</div>
            <div>Sunday</div>
        </div>

        <!-- Time Rows -->
        <template x-for="time in timeSlots" :key="time">
            <div class="grid grid-cols-8 divide-x divide-gray-200 border-b border-gray-100 last:border-b-0 items-center text-center">
                <div class="py-4 text-xs font-semibold text-gray-500 bg-gray-50/50" x-text="time"></div>
                <template x-for="day in days" :key="day">
                    <div class="p-2 h-16 flex items-center justify-center cursor-pointer transition select-none"
                         :class="getBgColor(schedule[day][time])"
                         @click="cycleStatus(day, time)">
                        <span class="text-xs font-semibold" :class="getTextColor(schedule[day][time])" x-text="schedule[day][time]"></span>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>

<script>
function availabilityManager() {
    return {
        days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        timeSlots: ['Morning', 'Afternoon', 'Evening'],
        states: ['Morning', 'Afternoon', 'Evening', 'Unavailable'],
        schedule: {
            'Monday': { 'Morning': 'Morning', 'Afternoon': 'Afternoon', 'Evening': 'Unavailable' },
            'Tuesday': { 'Morning': 'Morning', 'Afternoon': 'Unavailable', 'Evening': 'Evening' },
            'Wednesday': { 'Morning': 'Unavailable', 'Afternoon': 'Afternoon', 'Evening': 'Evening' },
            'Thursday': { 'Morning': 'Morning', 'Afternoon': 'Afternoon', 'Evening': 'Unavailable' },
            'Friday': { 'Morning': 'Morning', 'Afternoon': 'Afternoon', 'Evening': 'Evening' },
            'Saturday': { 'Morning': 'Unavailable', 'Afternoon': 'Unavailable', 'Evening': 'Unavailable' },
            'Sunday': { 'Morning': 'Unavailable', 'Afternoon': 'Unavailable', 'Evening': 'Unavailable' },
        },
        cycleStatus(day, time) {
            if (!this.schedule[day]) this.schedule[day] = {};
            let current = this.schedule[day][time] || 'Unavailable';
            let currentIndex = this.states.indexOf(current);
            let nextIndex = (currentIndex + 1) % this.states.length;
            this.schedule[day][time] = this.states[nextIndex];
        },
        getBgColor(status) {
            switch(status) {
                case 'Morning': return 'bg-emerald-50 hover:bg-emerald-100 border-emerald-200';
                case 'Afternoon': return 'bg-blue-50 hover:bg-blue-100 border-blue-200';
                case 'Evening': return 'bg-indigo-50 hover:bg-indigo-100 border-indigo-200';
                default: return 'bg-gray-50 hover:bg-gray-100 border-gray-100';
            }
        },
        getTextColor(status) {
            switch(status) {
                case 'Morning': return 'text-emerald-700';
                case 'Afternoon': return 'text-blue-700';
                case 'Evening': return 'text-indigo-700';
                default: return 'text-gray-400';
            }
        },
        saveAvailability() {
            alert('Availability preferences saved successfully!');
        }
    }
}
</script>
@endsection