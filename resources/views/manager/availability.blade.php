@extends('layouts.worksync')

@section('content')
@php
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $currentBranch = $activeBranch ?? \App\Support\BranchContext::activeBranch();
    $filteredUsers = $users->filter(function ($u) use ($currentBranch) {
        $branch = $u->branch ?: 'JB Lapu Lapu';
        return $branch === $currentBranch;
    });
    $studyLoadsMap = $studyLoadsByUser ?? collect();
@endphp

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Employee Availability & Study Loads</h1>
            <p class="text-sm text-gray-500 mt-1">Review weekly working availability, student class schedules, attached proof files, and custom schedule approvals.</p>
        </div>
        <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-4 py-2 rounded-xl border border-blue-100 w-fit">
            Branch: {{ $currentBranch }}
        </span>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    @forelse ($filteredUsers as $employee)
        @php
            $availByDay = ($employee->availabilities ?? collect())->keyBy('day_of_week');
            $empStudyLoads = $studyLoadsMap->get($employee->id, collect());
        @endphp

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-5">
            <!-- Employee Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-sm">
                        {{ strtoupper(substr($employee->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="font-bold text-gray-900 text-base">{{ $employee->name }}</div>
                        <div class="text-xs text-gray-500">{{ $employee->position ?? 'Dining Staff' }} &bull; {{ $employee->branch ?? 'JB Lapu Lapu' }}</div>
                    </div>
                </div>
                <span class="text-xs font-medium text-gray-500">{{ $employee->email }}</span>
            </div>

            <!-- Weekly Availability Grid -->
            <div class="space-y-2">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Weekly Availability</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-2.5">
                    @foreach ($days as $day)
                        @php
                            $avail = $availByDay->get($day);
                            $isAvail = $avail ? (bool) $avail->is_available : true;
                            $approval = $avail->approval_status ?? 'Approved';
                            $startFormatted = ($avail && $avail->start_time)
                                ? \Carbon\Carbon::parse($avail->start_time)->format('g:i A')
                                : '12:00 AM';
                            $endFormatted = ($avail && $avail->end_time)
                                ? \Carbon\Carbon::parse($avail->end_time)->format('g:i A')
                                : '11:59 PM';
                        @endphp
                        <div class="p-3 rounded-xl border text-xs flex flex-col justify-between gap-2 {{ $isAvail ? 'bg-emerald-50/40 border-emerald-200' : 'bg-gray-50 border-gray-200 text-gray-500' }}">
                            <div>
                                <div class="flex items-center justify-between gap-1 mb-1">
                                    <span class="font-bold text-gray-800">{{ $day }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $isAvail ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $isAvail ? 'Available' : 'Off' }}
                                    </span>
                                </div>

                                @if ($isAvail)
                                    <div class="text-emerald-700 font-medium">
                                        {{ $startFormatted }} – {{ $endFormatted }}
                                    </div>
                                @else
                                    <div class="italic text-gray-400">Unavailable</div>
                                @endif
                            </div>

                            @if ($avail && $approval !== 'Approved')
                                <div class="pt-1 border-t border-amber-200/70 space-y-1.5">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $approval === 'Rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $approval }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('manager.availability.approval', $avail->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="approval_status" value="Approved">
                                            <button type="submit" class="px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-semibold cursor-pointer">
                                                Approve
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('manager.availability.approval', $avail->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="approval_status" value="Rejected">
                                            <button type="submit" class="px-2 py-1 rounded bg-red-600 hover:bg-red-700 text-white text-[10px] font-semibold cursor-pointer">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Student Study Loads -->
            <div class="space-y-2">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Student Study Load & Attached Files</div>
                @if ($empStudyLoads->isEmpty())
                    <div class="text-xs text-gray-400 italic bg-gray-50 border border-gray-200 rounded-xl p-3">
                        No study load entries submitted for this employee.
                    </div>
                @else
                    <div class="divide-y divide-gray-100 border border-gray-200 rounded-xl overflow-hidden text-xs">
                        @foreach ($empStudyLoads as $load)
                            <div class="p-3 bg-white flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">
                                        {{ $load->day_of_week }}
                                    </span>
                                    <span class="font-semibold text-gray-900">
                                        @if ($load->subject_code) {{ $load->subject_code }} — @endif{{ $load->subject_title }}
                                    </span>
                                    <span class="text-gray-500">
                                        {{ \Carbon\Carbon::parse($load->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($load->end_time)->format('g:i A') }}
                                    </span>
                                </div>
                                @if (!empty($load->attachment_path))
                                    <a href="{{ asset('storage/' . $load->attachment_path) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">
                                        View Uploaded File
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">No file attached</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center text-sm text-gray-500">
            No employees found for {{ $currentBranch }}.
        </div>
    @endforelse
</div>
@endsection