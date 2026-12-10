@extends('layouts.worksync')

@section('content')
@php
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $suggestedSlots = $suggestedSlots ?? [];
    $studyLoads = $studyLoads ?? collect();
@endphp

<div class="max-w-6xl mx-auto space-y-5" x-data="{
    statusNotice: '',
    applySuggested() {
        const slots = @js($suggestedSlots);
        let appliedCount = 0;

        Object.keys(slots).forEach((day) => {
            const slot = slots[day];
            if (!slot) return;
            const checkbox = document.querySelector(`input[name='availability[${day}][active]']`);
            const startInput = document.querySelector(`input[name='availability[${day}][start]']`);
            const endInput = document.querySelector(`input[name='availability[${day}][end]']`);
            if (checkbox) checkbox.checked = Boolean(slot.available);
            if (startInput && slot.start) startInput.value = slot.start;
            if (endInput && slot.end) endInput.value = slot.end;
            appliedCount++;
        });

        this.statusNotice = appliedCount > 0
            ? 'Suggested free hours applied to the form below. Click Save Changes to save.'
            : 'No study load schedule found to compute free hours.';
    }
}">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 leading-tight">My Weekly Availability & Study Load</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Add your study load or upload a PDF/image schedule to auto-compute free hours, then adjust before saving.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" @click="applySuggested()" class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold px-3.5 py-2 rounded-xl text-xs transition border border-slate-300 cursor-pointer whitespace-nowrap">
                Apply Free Time from Study Load
            </button>
            <button type="submit" form="availability-form" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl text-xs sm:text-sm transition shadow-sm cursor-pointer whitespace-nowrap">
                Save Changes
            </button>
        </div>
    </div>

    <div x-show="statusNotice" x-transition class="p-3 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl text-xs font-medium flex items-center justify-between gap-2">
        <span x-text="statusNotice"></span>
        <button type="button" @click="statusNotice = ''" class="text-blue-600 hover:text-blue-800 font-bold text-xs cursor-pointer">✕</button>
    </div>

    @if(session('success'))
        <div class="p-3.5 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-xl text-xs sm:text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3.5 bg-red-100 border border-red-200 text-red-700 rounded-xl text-xs sm:text-sm font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- STUDY LOAD SECTION -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 sm:p-5 space-y-4">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-gray-900">Student Study Load & Schedule Proof</h3>
            <p class="text-xs text-gray-500">Enter your class details manually and attach a PDF or image copy of your study load if available.</p>
        </div>

        <form action="{{ route('availability.study-load.store') }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 p-3.5 sm:p-4 rounded-xl border border-gray-200 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-2 min-w-0">
                    <label class="block text-[10px] font-semibold text-gray-600 uppercase mb-1">Course Code</label>
                    <input type="text" name="subject_code" placeholder="e.g. IT 301" class="w-full border-gray-300 rounded-lg text-xs p-2 bg-white">
                </div>
                <div class="lg:col-span-4 min-w-0">
                    <label class="block text-[10px] font-semibold text-gray-600 uppercase mb-1">Subject / Class Title</label>
                    <input type="text" name="subject_title" required placeholder="e.g. Web Systems & Technologies" class="w-full border-gray-300 rounded-lg text-xs p-2 bg-white">
                </div>
                <div class="lg:col-span-2 min-w-0">
                    <label class="block text-[10px] font-semibold text-gray-600 uppercase mb-1">Day</label>
                    <select name="day_of_week" required class="w-full border-gray-300 rounded-lg text-xs p-2 bg-white">
                        @foreach($days as $day)
                            <option value="{{ $day }}">{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2 min-w-0">
                    <label class="block text-[10px] font-semibold text-gray-600 uppercase mb-1">Start</label>
                    <input type="time" name="start_time" required value="09:00" class="w-full border-gray-300 rounded-lg text-xs p-2 bg-white">
                </div>
                <div class="lg:col-span-2 min-w-0">
                    <label class="block text-[10px] font-semibold text-gray-600 uppercase mb-1">End</label>
                    <input type="time" name="end_time" required value="12:00" class="w-full border-gray-300 rounded-lg text-xs p-2 bg-white">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 min-w-0 flex-1">
                    <label class="text-[10px] font-semibold text-gray-600 uppercase shrink-0">PDF / Image:</label>
                    <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="block w-full max-w-sm text-xs text-gray-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-gray-300 file:text-xs file:font-semibold file:bg-white file:text-gray-700 hover:file:bg-gray-100 cursor-pointer">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-xs transition cursor-pointer whitespace-nowrap shrink-0">
                    + Add Class
                </button>
            </div>
        </form>

        @if($studyLoads->isNotEmpty())
            <div class="divide-y divide-gray-100 border border-gray-200 rounded-xl overflow-hidden">
                @foreach($studyLoads as $load)
                    <div class="p-3 flex items-center justify-between text-xs bg-white hover:bg-gray-50 gap-3">
                        <div class="flex items-center gap-2.5 flex-wrap min-w-0">
                            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold shrink-0">
                                {{ $load->day_of_week }}
                            </span>
                            <span class="font-semibold text-gray-900">
                                @if($load->subject_code) {{ $load->subject_code }} — @endif{{ $load->subject_title }}
                            </span>
                            <span class="text-gray-500 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($load->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($load->end_time)->format('g:i A') }}
                            </span>
                            @if($load->attachment_path)
                                <a href="{{ asset('storage/' . $load->attachment_path) }}" target="_blank" class="text-blue-600 hover:underline font-semibold whitespace-nowrap">
                                    View File
                                </a>
                            @endif
                        </div>
                        <form action="{{ route('availability.study-load.destroy', $load->id) }}" method="POST" class="inline shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold cursor-pointer">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- TOP SECTION: Availability Summary Preview -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 sm:p-5 space-y-3.5">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-gray-900">Availability Summary</h3>
            <p class="text-xs text-gray-500">Overview of your current weekly schedule settings and approval status.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5">
            @foreach($days as $day)
                @php
                    $savedDay = $availabilities[$day] ?? null;
                    $isAvailable = $savedDay ? (bool) $savedDay->is_available : true;
                    $approvalStatus = $savedDay->approval_status ?? 'Approved';
                    $startFormatted = ($savedDay && $savedDay->start_time)
                        ? \Carbon\Carbon::parse($savedDay->start_time)->format('g:i A')
                        : '12:00 AM';
                    $endFormatted = ($savedDay && $savedDay->end_time)
                        ? \Carbon\Carbon::parse($savedDay->end_time)->format('g:i A')
                        : '11:59 PM';
                @endphp
                <div class="p-2.5 rounded-xl border text-xs flex flex-col justify-between min-w-0 {{ $isAvailable ? 'bg-emerald-50/50 border-emerald-200' : 'bg-gray-50 border-gray-200 text-gray-400' }}">
                    <div class="min-w-0">
                        <div class="flex items-center justify-between gap-1 mb-1">
                            <span class="font-bold text-gray-800 text-[11px] truncate">{{ $day }}</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold shrink-0 {{ $isAvailable ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ $isAvailable ? 'Available' : 'Off' }}
                            </span>
                        </div>
                        @if($isAvailable)
                            <div class="text-emerald-700 font-medium text-[11px] leading-snug">
                                {{ $startFormatted }} – {{ $endFormatted }}
                            </div>
                        @else
                            <div class="text-gray-400 mt-1 italic text-[11px]">No hours set</div>
                        @endif
                        @if($approvalStatus !== 'Approved')
                            <div class="mt-1">
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800">
                                    {{ $approvalStatus }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- BOTTOM SECTION: Edit & Save Form -->
    <form id="availability-form" action="{{ route('availability.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm divide-y divide-gray-100 overflow-hidden">
            <div class="p-3.5 sm:p-4 bg-gray-50 border-b border-gray-200 font-semibold text-gray-700 text-xs sm:text-sm">
                Edit Working Hours and Days
            </div>

            @foreach($days as $day)
                @php
                    $savedDay = $availabilities[$day] ?? null;
                    $isAvailable = $savedDay ? (bool) $savedDay->is_available : true;
                    $startTime = $savedDay && $savedDay->start_time ? \Carbon\Carbon::parse($savedDay->start_time)->format('H:i') : '00:00';
                    $endTime = $savedDay && $savedDay->end_time ? \Carbon\Carbon::parse($savedDay->end_time)->format('H:i') : '23:59';
                    $slot = $suggestedSlots[$day] ?? null;
                @endphp
                <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/50 transition">
                    <div class="min-w-[170px]">
                        <h3 class="text-sm font-bold text-gray-900">{{ $day }}</h3>
                        <label class="inline-flex items-center gap-1.5 mt-1 cursor-pointer">
                            <input type="checkbox" name="availability[{{ $day }}][active]" value="1" {{ $isAvailable ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                            <span class="text-xs text-gray-500">Available</span>
                        </label>
                        @if($slot && $studyLoads->where('day_of_week', $day)->isNotEmpty())
                            <div class="text-[11px] text-blue-600 mt-1">
                                Free slot: {{ $slot['available'] ? ($slot['start'] . ' – ' . $slot['end']) : 'No free block' }}
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 flex-wrap">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-semibold text-gray-400 uppercase">From:</span>
                            <input type="time" name="availability[{{ $day }}][start]" value="{{ $startTime }}" class="border-gray-300 rounded-lg text-xs p-2 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        </div>
                        <span class="text-gray-400 font-bold">–</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-semibold text-gray-400 uppercase">To:</span>
                            <input type="time" name="availability[{{ $day }}][end]" value="{{ $endTime }}" class="border-gray-300 rounded-lg text-xs p-2 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end pt-1">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition shadow-sm cursor-pointer">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection