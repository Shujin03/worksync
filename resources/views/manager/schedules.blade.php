@extends('layouts.worksync')

@section('content')
<div x-data="{
        openModal: false,
        editMode: false,
        shiftId: '',
        userId: '',
        station: '',
        date: '',
        startTime: '',
        endTime: '',
        shiftType: 'Regular',
        status: 'Upcoming',
        allowEarlyClockIn: false,
        parseMinutes(timeStr) {
            if (!timeStr) return null;
            const match = String(timeStr).trim().match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?\s*(AM|PM)?$/i);
            if (!match) return null;

            let hours = parseInt(match[1], 10);
            const minutes = parseInt(match[2], 10);
            const meridiem = match[4] ? match[4].toUpperCase() : null;

            if (meridiem === 'PM' && hours < 12) hours += 12;
            if (meridiem === 'AM' && hours === 12) hours = 0;

            const total = hours * 60 + minutes;
            return total === 0 ? 1440 : total;
        },
        get shiftTypeMismatchMessage() {
            const type = (this.shiftType || 'Regular').trim().toLowerCase();
            if (type === 'regular' || type === '') return '';

            const startMinRaw = this.parseMinutes(this.startTime);
            const endMinRaw = this.parseMinutes(this.endTime);
            if (startMinRaw === null || endMinRaw === null) return '';

            const startTod = startMinRaw === 1440 ? 0 : startMinRaw;
            const endTod = endMinRaw === 1440 ? 0 : endMinRaw;

            // Evening start (6:00 PM [1080] - 11:59 PM [1439]) and morning out (12:00 AM [0] - 11:59 AM [719])
            const isEveningToMorning = startTod >= 1080 && startTod < 1440 && endTod < 720;

            if (type === 'graveyard' || type === 'gy') {
                if (!isEveningToMorning) {
                    return 'Graveyard (GY) shift applies to schedules that start in the evening and end in the morning.';
                }
                return '';
            }

            if (isEveningToMorning) {
                return 'Evening-to-morning schedules should be set as Graveyard (GY).';
            }

            let endMin = endMinRaw;
            if (endMin <= startMinRaw) {
                endMin += 1440;
            }

            if (type === 'opening' && (startMinRaw < 240 || startMinRaw > 450 || endMin > 1170)) {
                return 'Opening shift does not match the assigned schedule hours.';
            }

            if ((type === 'mid shift' || type === 'mid') && (startMinRaw < 450 || startMinRaw > 870 || endMin > 1350)) {
                return 'Mid Shift does not match the assigned schedule hours.';
            }

            if (type === 'closing' && (startMinRaw < 840 && endMin < 1320)) {
                return 'Closing shift does not match the assigned schedule hours.';
            }

            return '';
        }
     }"
     class="max-w-6xl mx-auto space-y-6">

    <!-- Header & Create Button -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Shift Management</h1>
            <p class="text-sm text-gray-500">Review, assign, and manage employee weekly shifts.</p>
        </div>
        
        <button @click="editMode = false; shiftId = ''; userId = ''; station = ''; date = ''; startTime = ''; endTime = ''; shiftType = 'Regular'; status = 'Upcoming'; allowEarlyClockIn = false; openModal = true" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl text-sm transition flex items-center gap-2 shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create New Shift
        </button>
    </div>

    <!-- Success Message Alert -->
    @if(session('success'))
        <div class="p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation Error Alert -->
    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm space-y-1">
            <div class="font-semibold">Unable to save shift:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Shift List Display -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
        <h3 class="text-base font-bold text-gray-900 mb-4">Assigned Shifts</h3>
        
        @forelse($shifts as $shift)
            @php
                $shiftDate = \Carbon\Carbon::parse($shift->date);
                $dayOfWeek = $shiftDate->format('D');
                $fullDayName = $shiftDate->format('l');
                $dayNumber = $shiftDate->format('d');
            @endphp
            <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-600 text-white p-3 rounded-xl font-bold text-center min-w-[65px]">
                        <div class="text-xs uppercase">{{ $dayOfWeek }}</div>
                        <div class="text-lg leading-none mt-0.5">{{ $dayNumber }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-0.5">{{ $fullDayName }}</div>
                        <div class="text-sm font-bold text-gray-900">{{ $shift->user->name ?? 'Unassigned' }} — <span class="text-blue-700 bg-blue-100 px-2 py-0.5 rounded text-xs">{{ $shift->station }}</span></div>
                        <p class="text-xs text-gray-600 mt-0.5">
                            {{ \Carbon\Carbon::parse($shift->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($shift->end_time)->format('g:i A') }} ({{ $shift->shift_type }})
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <span class="bg-emerald-100 text-emerald-700 font-semibold text-xs px-3 py-1 rounded-full">
                        {{ $shift->status ?? 'Upcoming' }}
                    </span>
                    
                    <!-- Edit Button -->
                    <button @click="editMode = true; shiftId = '{{ $shift->id }}'; userId = '{{ $shift->user_id }}'; station = '{{ $shift->station }}'; date = '{{ $shift->date }}'; startTime = '{{ $shift->start_time }}'; endTime = '{{ $shift->end_time }}'; shiftType = '{{ $shift->shift_type }}'; status = '{{ $shift->status }}'; allowEarlyClockIn = {{ $shift->allow_early_clock_in ? 'true' : 'false' }}; openModal = true" class="text-xs bg-gray-100 hover:bg-gray-200 font-semibold text-gray-700 px-3 py-1.5 rounded-lg transition">
                        Edit
                    </button>

                    <!-- Delete Button -->
                    <form action="{{ route('shifts.destroy', $shift->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this shift?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs bg-red-50 hover:bg-red-100 font-semibold text-red-600 px-3 py-1.5 rounded-lg transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-500 text-center py-4">No shifts created yet.</p>
        @endforelse
    </div>

    <!-- CREATE / EDIT SHIFT MODAL -->
    <div x-show="openModal" 
         x-cloak
         class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        
        <div @click.away="openModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
            <div class="flex justify-between items-center border-b pb-3">
                <h3 class="text-lg font-bold text-gray-900" x-text="editMode ? 'Edit Shift' : 'Assign New Shift'"></h3>
                <button @click="openModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <form :action="editMode ? '/shifts/' + shiftId : '{{ route('shifts.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                
                <!-- Select Employee -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Select Employee</label>
                    <select name="user_id" x-model="userId" required class="w-full border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choose Staff --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Station Dropdown Choices -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Station / Location</label>
                    <select name="station" x-model="station" required class="w-full border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Select Station --</option>
                        <optgroup label="Production Stations">
                            <option value="PC">PC</option>
                            <option value="Pantry">Pantry</option>
                            <option value="Fry">Fry</option>
                            <option value="Grill">Grill</option>
                            <option value="Back Up Soda">Back Up Soda</option>
                            <option value="Stockman">Stockman</option>
                            <option value="CIC Kitchen">CIC Kitchen</option>
                            <option value="Washer / Soda">Washer / Soda</option>
                            <option value="Graveyard">Graveyard</option>
                        </optgroup>
                        <optgroup label="Service Stations">
                            <option value="Admin Cashier">Admin Cashier</option>
                            <option value="Counter Op">Counter Op</option>
                            <option value="Counter Cl">Counter Cl</option>
                            <option value="Food Warmer">Food Warmer</option>
                            <option value="Dispatcher">Dispatcher</option>
                            <option value="Soda Tender">Soda Tender</option>
                            <option value="Jeds">Jeds</option>
                            <option value="Dining Annex">Dining Annex</option>
                            <option value="Dining 2nd Floor">Dining 2nd Floor</option>
                            <option value="CIC">CIC</option>
                            <option value="Maintenance">Maintenance</option>
                        </optgroup>
                    </select>
                </div>

                <!-- Shift Date -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Shift Date</label>
                    <input type="date" name="date" x-model="date" required class="w-full border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Time Range -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Start Time</label>
                        <input type="time" name="start_time" x-model="startTime" required class="w-full border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">End Time</label>
                        <input type="time" name="end_time" x-model="endTime" required class="w-full border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Shift Type -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Shift Type</label>
                    <select name="shift_type" x-model="shiftType" :class="shiftTypeMismatchMessage ? 'border-red-500 ring-2 ring-red-200' : 'border-gray-300 focus:ring-blue-500'" class="w-full rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2">
                        <option value="Regular">Regular</option>
                        <option value="Mid Shift">Mid Shift</option>
                        <option value="Closing">Closing</option>
                        <option value="Opening">Opening</option>
                        <option value="Graveyard">Graveyard (GY)</option>
                    </select>
                    <p x-show="shiftTypeMismatchMessage" x-text="shiftTypeMismatchMessage" class="mt-1.5 text-xs font-medium text-red-600"></p>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">Initial Status</label>
                    <select name="status" x-model="status" class="w-full border-gray-300 rounded-xl text-sm p-2.5 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="Upcoming">Upcoming</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>

                <!-- Early Clock-In Override -->
                <div class="pt-1">
                    <label class="inline-flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox"
                               name="allow_early_clock_in"
                               value="1"
                               x-model="allowEarlyClockIn"
                               class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-gray-700">
                            <span class="font-semibold block">Allow Early Clock-In</span>
                            <span class="text-gray-500">Allows clocking in anytime before shift start; default is 5 minutes early.</span>
                        </span>
                    </label>
                </div>

                <!-- Modal Actions -->
                <div class="flex justify-end gap-2 pt-3 border-t">
                    <button type="button" @click="openModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-semibold">Cancel</button>
                    <button type="submit"
                            :disabled="Boolean(shiftTypeMismatchMessage)"
                            :class="shiftTypeMismatchMessage ? 'bg-blue-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'"
                            class="px-4 py-2 text-white rounded-xl text-sm font-semibold transition"
                            x-text="editMode ? 'Update Shift' : 'Save Shift'"></button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection