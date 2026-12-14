@extends('layouts.worksync')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{
    fixModalOpen: false,
    editingShift: {
        id: null,
        userId: '',
        userName: '',
        station: '',
        date: '',
        startTime: '',
        endTime: '',
        shiftType: 'Regular',
        status: 'Scheduled',
        updateUrl: ''
    },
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
        const type = (this.editingShift.shiftType || 'Regular').trim().toLowerCase();
        if (type === 'regular' || type === '') return '';

        const startMin = this.parseMinutes(this.editingShift.startTime);
        const endMinRaw = this.parseMinutes(this.editingShift.endTime);
        if (startMin === null || endMinRaw === null) return '';

        let endMin = endMinRaw;
        if (endMin <= startMin) {
            endMin += 1440;
        }

        if (type === 'opening') {
            if (startMin < 240 || startMin > 450 || endMin > 1170) {
                return 'The selected Opening shift does not match this schedule time range.';
            }
        }

        if (type === 'mid' || type === 'mid shift') {
            if (startMin < 450 || startMin > 870 || endMin > 1350) {
                return 'The selected Mid shift does not match this schedule time range.';
            }
        }

        if (type === 'closing') {
            if (startMin < 840 && endMin < 1320) {
                return 'The selected Closing shift does not match this schedule time range.';
            }
        }

        if (type === 'graveyard' || type === 'gy') {
            if (startMin < 1260 || endMin <= 1440) {
                return 'The selected Graveyard shift does not match this schedule time range.';
            }
        }

        return '';
    },
    openFixModal(conflict) {
        const s = conflict.shift || {};
        this.editingShift = {
            id: s.id,
            userId: s.user_id || (conflict.user ? conflict.user.id : ''),
            userName: conflict.user ? conflict.user.name : 'Employee',
            station: s.station || '',
            date: s.date || '',
            startTime: (s.start_time || '').substring(0, 5),
            endTime: (s.end_time || '').substring(0, 5),
            shiftType: s.shift_type || 'Regular',
            status: s.status || 'Scheduled',
            updateUrl: `/shifts/${s.id}`
        };
        this.fixModalOpen = true;
    }
}">
    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Schedule Conflicts</h1>
            <p class="text-sm text-gray-500 mt-0.5">Review shifts that overlap with school schedules or unavailable employee hours.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="bg-red-50 text-red-700 text-xs font-semibold px-4 py-2 rounded-xl border border-red-200">
                Active Conflicts: {{ count($conflicts) }}
            </span>
            <a href="{{ route('manager.schedules') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3.5 py-2 rounded-xl text-xs transition">
                Full Schedule View &rarr;
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Conflicts List -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 font-semibold uppercase text-xs">
                        <th class="p-4">Employee</th>
                        <th class="p-4">Shift Date & Time</th>
                        <th class="p-4">Conflict Issue</th>
                        <th class="p-4 text-right">Action</th>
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
                                    @if(!empty($conflict['shift']->shift_type))
                                        • <span class="font-medium text-gray-700">{{ $conflict['shift']->shift_type }}</span>
                                    @endif
                                </div>
                                @if(!empty($conflict['shift']->station))
                                    <div class="text-[11px] text-blue-600 font-medium mt-0.5">Station: {{ $conflict['shift']->station }}</div>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    {{ $conflict['conflict_type'] }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">{{ $conflict['details'] }}</div>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click='openFixModal(@json($conflict))'
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-3 py-1.5 rounded-xl text-xs transition cursor-pointer"
                                    >
                                        Fix Shift
                                    </button>
                                    <a href="{{ route('manager.schedules') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded-xl text-xs transition">
                                        Schedule
                                    </a>
                                </div>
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

    <!-- Quick Fix Shift Modal -->
    <div
        x-show="fixModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
    >
        <div @click.away="fixModalOpen = false" class="bg-white rounded-2xl border border-gray-200 shadow-xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Resolve Shift Conflict</h2>
                    <p class="text-xs text-gray-500" x-text="'Employee: ' + editingShift.userName"></p>
                </div>
                <button type="button" @click="fixModalOpen = false" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            </div>

            <form method="POST" :action="editingShift.updateUrl" class="space-y-4">
                @csrf
                @method('PUT')

                <input type="hidden" name="user_id" :value="editingShift.userId">

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Station</label>
                    <input type="text" name="station" x-model="editingShift.station" required class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Shift Date</label>
                    <input type="date" name="date" x-model="editingShift.date" required class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Start Time</label>
                        <input type="time" name="start_time" x-model="editingShift.startTime" required class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">End Time</label>
                        <input type="time" name="end_time" x-model="editingShift.endTime" required class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Shift Type</label>
                    <select
                        name="shift_type"
                        x-model="editingShift.shiftType"
                        :class="shiftTypeMismatchMessage ? 'border-red-500 ring-2 ring-red-200' : 'border-gray-300 focus:border-blue-500'"
                        class="w-full border rounded-xl px-3 py-2 text-sm focus:outline-none bg-white"
                    >
                        <option value="Regular">Regular</option>
                        <option value="Opening">Opening</option>
                        <option value="Mid">Mid</option>
                        <option value="Closing">Closing</option>
                        <option value="Graveyard">Graveyard</option>
                    </select>
                    <p x-show="shiftTypeMismatchMessage" x-text="shiftTypeMismatchMessage" class="mt-1.5 text-xs font-medium text-red-600"></p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" x-model="editingShift.status" required class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500 bg-white">
                        <option value="Scheduled">Scheduled</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="fixModalOpen = false" class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="Boolean(shiftTypeMismatchMessage)"
                        :class="shiftTypeMismatchMessage ? 'bg-blue-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'"
                        class="px-4 py-2 rounded-xl text-xs font-semibold text-white shadow transition cursor-pointer"
                    >
                        Save & Re-check Conflict
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection