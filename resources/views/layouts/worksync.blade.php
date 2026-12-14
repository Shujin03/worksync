<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Employee Scheduling App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen md:h-screen md:flex md:overflow-hidden overflow-x-hidden">

    @php
        $branches = [
            'JB Lapu Lapu' => ['code' => 'LL', 'location' => 'Lapu-Lapu City, Cebu'],
            'JB Centro'    => ['code' => 'CT', 'location' => 'Mandaue / Centro, Cebu'],
            'JB Briones'   => ['code' => 'BR', 'location' => 'Cebu City, Cebu'],
        ];

        $isAdmin = auth()->user()->role === 'admin';
        $userBranch = in_array(auth()->user()->branch ?? '', array_keys($branches))
            ? auth()->user()->branch
            : 'JB Lapu Lapu';

        $activeBranchName = $isAdmin
            ? session('active_branch', $userBranch)
            : $userBranch;

        if (!array_key_exists($activeBranchName, $branches)) {
            $activeBranchName = 'JB Lapu Lapu';
        }
        $activeBranch = $branches[$activeBranchName];
    @endphp

    <!-- MOBILE BACKDROP -->
    <div
        id="worksync-backdrop"
        onclick="closeWorkSyncMobileSidebar()"
        class="fixed inset-0 bg-slate-950/60 z-40 hidden md:hidden"
    ></div>

    <!-- SIDEBAR -->
    <aside
        id="worksync-sidebar"
        style="transform: translateX(-100%);"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0a1128] text-white flex flex-col p-4 shrink-0 h-screen transition-all duration-200 ease-out md:static md:!transform-none"
    >
        <!-- Top Section (Logo, Branch, and Scrollable Navigation) -->
        <div class="flex-1 overflow-y-auto pr-1 space-y-4 [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-thumb]:bg-blue-900/40 [&::-webkit-scrollbar-thumb]:rounded-full">
            <!-- Logo + Close / Collapse Button -->
            <div class="flex items-center justify-between px-2 py-3">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="bg-blue-600 p-2 rounded-xl text-white font-bold flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="text-xl font-bold tracking-wide truncate">WorkSync</span>
                </div>
                <button
                    type="button"
                    onclick="closeOrCollapseSidebar()"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-white hover:bg-[#141f3d] cursor-pointer shrink-0"
                    title="Close / Collapse sidebar"
                    aria-label="Close sidebar"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Branch Switcher (Admin can switch; Manager/Employee locked to assigned branch) -->
            @if ($isAdmin)
                <div class="relative" x-data="{ branchOpen: false }">
                    <button
                        type="button"
                        @click="branchOpen = !branchOpen"
                        class="w-full bg-[#141f3d] hover:bg-[#1a2952] p-3 rounded-xl flex items-center justify-between border border-blue-900/50 cursor-pointer transition text-left"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="bg-blue-600/30 text-blue-400 font-semibold text-xs px-2 py-1 rounded shrink-0">
                                {{ $activeBranch['code'] }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold truncate">{{ $activeBranchName }}</div>
                                <div class="text-xs text-gray-400 truncate">{{ $activeBranch['location'] }}</div>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="{ 'rotate-90': branchOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <!-- Branch Dropdown -->
                    <div
                        x-show="branchOpen"
                        @click.away="branchOpen = false"
                        x-transition
                        class="mt-2 bg-[#141f3d] border border-blue-800/70 rounded-xl p-1.5 shadow-xl space-y-1 z-40"
                        style="display: none;"
                    >
                        @foreach ($branches as $branchName => $meta)
                            <form method="POST" action="{{ route('branch.switch') }}">
                                @csrf
                                <input type="hidden" name="branch" value="{{ $branchName }}">
                                <button
                                    type="submit"
                                    class="w-full flex items-center justify-between px-2.5 py-2 rounded-lg text-xs transition cursor-pointer {{ $branchName === $activeBranchName ? 'bg-blue-600 text-white font-semibold' : 'text-gray-300 hover:bg-[#1e2e5a]' }}"
                                >
                                    <div class="flex items-center gap-2.5 text-left">
                                        <span class="px-1.5 py-0.5 rounded text-[11px] font-bold {{ $branchName === $activeBranchName ? 'bg-white/20 text-white' : 'bg-blue-600/20 text-blue-400' }}">
                                            {{ $meta['code'] }}
                                        </span>
                                        <div>
                                            <div class="leading-tight">{{ $branchName }}</div>
                                            <div class="text-[10px] {{ $branchName === $activeBranchName ? 'text-blue-100' : 'text-gray-400' }}">
                                                {{ $meta['location'] }}
                                            </div>
                                        </div>
                                    </div>
                                    @if ($branchName === $activeBranchName)
                                        <span class="text-[10px] uppercase tracking-wider font-bold">Active</span>
                                    @endif
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="w-full bg-[#141f3d] p-3 rounded-xl flex items-center justify-between border border-blue-900/50 text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="bg-blue-600/30 text-blue-400 font-semibold text-xs px-2 py-1 rounded shrink-0">
                            {{ $activeBranch['code'] }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-semibold truncate">{{ $activeBranchName }}</div>
                            <div class="text-xs text-gray-400 truncate">{{ $activeBranch['location'] }}</div>
                        </div>
                    </div>
                    <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold shrink-0">Assigned</span>
                </div>
            @endif

            <!-- Navigation Links -->
            <div class="text-xs font-semibold text-gray-400 uppercase px-2 mb-2">Workspace</div>
            <nav class="space-y-1">
                <a href="{{ route('home') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                @if (auth()->user()->role === 'employee')
                    <a href="{{ route('schedule') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('schedule') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        My Schedule
                    </a>
                    <a href="{{ route('team.schedule') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('team.schedule') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Team Schedule
                    </a>
                    <a href="{{ route('availability') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('availability') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        School & Availability
                    </a>
                    <a href="{{ route('requests') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('requests') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Request Schedule Change
                        </div>
                    </a>
                    <a href="{{ route('attendance') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('attendance') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Attendance Logs
                    </a>
                @endif

                @if (in_array(auth()->user()->role, ['manager', 'admin']))
                    <div class="text-xs font-semibold text-gray-400 uppercase px-2 pt-4 mb-2">Management</div>

                    <a href="{{ route('manager.schedules') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.schedules') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Schedule
                    </a>

                    <a href="{{ route('manager.master-schedule') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.master-schedule') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        Master Schedule
                    </a>

                    <a href="{{ route('manager.employees.index') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.employees.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Employees
                    </a>

                    <a href="{{ route('manager.availability') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.availability') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Availability
                    </a>

                    @php
                        $managerConflictCount = 0;
                        if (class_exists(\App\Http\Controllers\ConflictController::class)) {
                            $managerConflictCount = count(\App\Http\Controllers\ConflictController::detectConflicts($activeBranchName));
                        }
                    @endphp

                    <a href="{{ route('manager.conflicts') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.conflicts') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Conflicts
                        </div>
                        @if($managerConflictCount > 0)
                            <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full font-bold">{{ $managerConflictCount }}</span>
                        @endif
                    </a>

                    @php
                        $managerPendingCount = 0;
                        if (class_exists(\App\Models\ShiftRequest::class)) {
                            $pendingQuery = \App\Models\ShiftRequest::where('status', 'Pending Review');
                            $managerPendingCount = class_exists(\App\Support\BranchContext::class)
                                ? \App\Support\BranchContext::scopeShiftRequests($pendingQuery, $activeBranchName)->count()
                                : $pendingQuery->count();
                        }
                    @endphp

                    <a href="{{ route('manager.requests') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.requests') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Requests
                        </div>
                        @if($managerPendingCount > 0)
                            <span class="bg-amber-500 text-white text-xs px-2 py-0.5 rounded-full font-bold">{{ $managerPendingCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('manager.attendance') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.attendance') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        Attendance
                    </a>

                    <a href="{{ route('manager.reports') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('manager.reports') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Reports
                    </a>
                @endif

                @if (auth()->user()->role === 'admin')
                    <div class="text-xs font-semibold text-gray-400 uppercase px-2 pt-4 mb-2">Administration</div>
                    <a href="{{ route('users.index') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Users & Roles
                    </a>
                @endif

                <div class="pt-4"></div>
                <a href="{{ route('profile.edit') }}" onclick="closeWorkSyncMobileSidebar()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-[#141f3d]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    Settings
                </a>
            </nav>
        </div>

        <!-- Footer / Logout (Pinned at the Bottom) -->
        <div class="space-y-3 pt-4 border-t border-blue-900/50 mt-2 shrink-0">
            <div class="bg-[#141f3d] p-3 rounded-xl border border-blue-900/50">
                <div class="text-xs font-bold text-gray-200">Need a hand?</div>
                <div class="text-xs text-gray-400 mt-0.5">Visit the WorkSync help center.</div>
                <a href="#" class="text-xs text-blue-400 font-semibold mt-2 inline-block">Get support &rarr;</a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-sm text-red-400 hover:text-red-300 font-medium px-2 py-1 w-full text-left cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen md:h-screen md:overflow-y-auto bg-gray-50">
        <!-- TOPBAR -->
        <header
            class="h-16 bg-white border-b border-gray-200 flex items-center justify-between gap-2 sm:gap-4 px-3 sm:px-6 md:px-8 shrink-0"
            x-data="{
                searchQuery: '',
                filterRows() {
                    const q = this.searchQuery.trim().toLowerCase();
                    const mainEl = document.querySelector('main');
                    if (!mainEl) return;

                    const rows = mainEl.querySelectorAll('table tbody tr');
                    if (!rows.length) return;

                    rows.forEach((row) => {
                        const text = row.innerText.toLowerCase();
                        row.style.display = (!q || text.includes(q)) ? '' : 'none';
                    });
                },
                jumpToMatch() {
                    const q = this.searchQuery.trim().toLowerCase();
                    if (!q) return;

                    const mainEl = document.querySelector('main');
                    const hasTableRows = mainEl && mainEl.querySelectorAll('table tbody tr').length > 0;
                    if (hasTableRows) {
                        this.filterRows();
                        return;
                    }

                    @if (in_array(auth()->user()->role, ['manager', 'admin']))
                        if (q.includes('user') || q.includes('role') || q.includes('approve') || q.includes('pending')) {
                            @if (auth()->user()->role === 'admin')
                                window.location.href = '{{ route('users.index') }}';
                                return;
                            @endif
                        }
                        if (q.includes('emp') || q.includes('staff')) {
                            window.location.href = '{{ route('manager.employees.index') }}';
                            return;
                        }
                        if (q.includes('conflict')) {
                            window.location.href = '{{ route('manager.conflicts') }}';
                            return;
                        }
                        if (q.includes('req')) {
                            window.location.href = '{{ route('manager.requests') }}';
                            return;
                        }
                        if (q.includes('att')) {
                            window.location.href = '{{ route('manager.attendance') }}';
                            return;
                        }
                        if (q.includes('avail')) {
                            window.location.href = '{{ route('manager.availability') }}';
                            return;
                        }
                        if (q.includes('master')) {
                            window.location.href = '{{ route('manager.master-schedule') }}';
                            return;
                        }
                        if (q.includes('sched') || q.includes('shift')) {
                            window.location.href = '{{ route('manager.schedules') }}';
                            return;
                        }
                    @else
                        if (q.includes('req')) {
                            window.location.href = '{{ route('requests') }}';
                            return;
                        }
                        if (q.includes('att')) {
                            window.location.href = '{{ route('attendance') }}';
                            return;
                        }
                        if (q.includes('avail') || q.includes('school')) {
                            window.location.href = '{{ route('availability') }}';
                            return;
                        }
                        if (q.includes('team')) {
                            window.location.href = '{{ route('team.schedule') }}';
                            return;
                        }
                        if (q.includes('sched') || q.includes('shift')) {
                            window.location.href = '{{ route('schedule') }}';
                            return;
                        }
                    @endif
                }
            }"
        >
            <div class="flex items-center gap-2 flex-1 min-w-0">
                <!-- Menu / Toggle Button -->
                <button
                    type="button"
                    onclick="toggleWorkSyncSidebar()"
                    class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg shrink-0 cursor-pointer"
                    title="Toggle sidebar"
                    aria-label="Open menu"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="relative flex-1 max-w-[160px] sm:max-w-sm md:w-96 md:flex-none">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 sm:pl-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input
                        x-ref="globalSearchInput"
                        x-model="searchQuery"
                        @input="filterRows()"
                        @keydown.enter.prevent="jumpToMatch()"
                        @keydown.escape="searchQuery = ''; filterRows(); $event.target.blur();"
                        type="text"
                        placeholder="Search..."
                        class="w-full pl-8 sm:pl-9 pr-7 sm:pr-8 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-xs sm:text-sm focus:outline-none focus:border-blue-500"
                    >
                    <button
                        x-show="searchQuery.length > 0"
                        type="button"
                        @click="searchQuery = ''; filterRows();"
                        title="Clear search"
                        class="absolute inset-y-0 right-2.5 sm:right-3 flex items-center text-xs text-gray-400 hover:text-gray-600 cursor-pointer"
                        style="display: none;"
                    >
                        ✕
                    </button>
                </div>
            </div>

            @php
                $currentUser = auth()->user();
                $isManagerOrAdmin = in_array($currentUser->role, ['manager', 'admin']);

                $managerConflictCount = 0;
                $managerPendingCount = 0;
                $employeeRequests = collect();
                $employeeRevisedShifts = collect();
                $latestEmployeeRequestId = 0;
                $latestRevisedShiftSignature = '';
                $hasPersonalUpdates = false;

                if ($isManagerOrAdmin) {
                    if (class_exists(\App\Http\Controllers\ConflictController::class)) {
                        $managerConflictCount = count(\App\Http\Controllers\ConflictController::detectConflicts($activeBranchName));
                    }

                    if (class_exists(\App\Models\ShiftRequest::class)) {
                        $pendingQuery = \App\Models\ShiftRequest::where('status', 'Pending Review');
                        $managerPendingCount = class_exists(\App\Support\BranchContext::class)
                            ? \App\Support\BranchContext::scopeShiftRequests($pendingQuery, $activeBranchName)->count()
                            : $pendingQuery->count();
                    }
                } else {
                    if (class_exists(\App\Models\ShiftRequest::class)) {
                        $employeeRequests = \App\Models\ShiftRequest::where('user_id', $currentUser->id)
                                            ->whereIn('status', ['Approved', 'Rejected'])
                                            ->latest()
                                            ->take(5)
                                            ->get();
                        if ($employeeRequests->isNotEmpty()) {
                            $latestEmployeeRequestId = (int) $employeeRequests->first()->id;
                        }
                    }

                    if (class_exists(\App\Models\Shift::class) && \Illuminate\Support\Facades\Schema::hasColumn('shifts', 'schedule_revised_at')) {
                        $employeeRevisedShifts = \App\Models\Shift::where('user_id', $currentUser->id)
                                                ->whereNotNull('schedule_revised_at')
                                                ->orderByDesc('schedule_revised_at')
                                                ->orderByDesc('id')
                                                ->take(5)
                                                ->get();
                        if ($employeeRevisedShifts->isNotEmpty()) {
                            $firstRev = $employeeRevisedShifts->first();
                            $latestRevisedShiftSignature = $firstRev->id . ':' . (string) $firstRev->schedule_revised_at;
                        }
                    }

                    $hasPersonalUpdates = $employeeRequests->isNotEmpty() || $employeeRevisedShifts->isNotEmpty();
                }
            @endphp

            <div class="flex items-center gap-2 sm:gap-4 shrink-0" x-data="{
                notificationOpen: false,
                latestId: {{ $latestEmployeeRequestId }},
                lastReadId: parseInt(localStorage.getItem('worksync_emp_last_read_{{ auth()->id() }}') || '0'),
                latestRevSig: @js($latestRevisedShiftSignature),
                lastReadRevSig: localStorage.getItem('worksync_emp_rev_sig_read_{{ auth()->id() }}') || '',
                get hasNewEmployeeNotif() {
                    return (this.latestId > this.lastReadId) || (this.latestRevSig !== '' && this.latestRevSig !== this.lastReadRevSig);
                },
                markEmployeeRead() {
                    this.lastReadId = this.latestId;
                    localStorage.setItem('worksync_emp_last_read_{{ auth()->id() }}', this.latestId);
                    this.lastReadRevSig = this.latestRevSig;
                    localStorage.setItem('worksync_emp_rev_sig_read_{{ auth()->id() }}', this.latestRevSig);
                }
            }">
                <!-- Notifications Bell Popover -->
                <div class="relative">
                    <button @click="notificationOpen = !notificationOpen" class="p-2 text-gray-500 hover:bg-gray-100 rounded-full relative cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>

                        @if($isManagerOrAdmin)
                            @if($managerPendingCount > 0 || $managerConflictCount > 0)
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-blue-600 rounded-full"></span>
                            @endif
                        @else
                            @if($hasPersonalUpdates)
                                <template x-if="hasNewEmployeeNotif">
                                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-blue-600 rounded-full"></span>
                                </template>
                            @endif
                        @endif
                    </button>

                    <!-- Popover Dropdown -->
                    <div x-show="notificationOpen" @click.away="notificationOpen = false" class="fixed sm:absolute right-3 sm:right-0 left-3 sm:left-auto mt-2 sm:w-80 bg-white rounded-xl shadow-xl border border-gray-200 py-3 z-50" style="display: none;">
                        <div class="px-4 pb-2 border-b border-gray-100 flex items-center justify-between">
                            <span class="font-semibold text-sm">Notifications</span>
                            <span class="text-xs text-blue-600">
                                @if($isManagerOrAdmin) Active alerts @else Personal Updates @endif
                            </span>
                        </div>
                        <div class="divide-y divide-gray-100 max-h-72 overflow-y-auto text-sm">
                            @if($isManagerOrAdmin)
                                @if($managerConflictCount > 0)
                                    <a href="{{ route('manager.conflicts') }}" class="p-3 hover:bg-gray-50 flex gap-3 transition">
                                        <span class="bg-red-100 text-red-600 p-2 rounded-lg h-fit">⚠️</span>
                                        <div>
                                            <div class="font-medium text-xs text-gray-900">Schedule Conflicts ({{ $managerConflictCount }})</div>
                                            <p class="text-xs text-gray-500">Click to review overlapping schedules and availability.</p>
                                            <span class="text-[10px] text-blue-600 font-semibold mt-1 inline-block">View Conflicts &rarr;</span>
                                        </div>
                                    </a>
                                @endif

                                @if($managerPendingCount > 0)
                                    <a href="{{ route('manager.requests') }}" class="p-3 hover:bg-gray-50 flex gap-3 transition">
                                        <span class="bg-amber-100 text-amber-600 p-2 rounded-lg h-fit">📥</span>
                                        <div>
                                            <div class="font-medium text-xs text-gray-900">Pending Requests ({{ $managerPendingCount }})</div>
                                            <p class="text-xs text-gray-500">Review employee shift change and swap requests.</p>
                                            <span class="text-[10px] text-blue-600 font-semibold mt-1 inline-block">Review Requests &rarr;</span>
                                        </div>
                                    </a>
                                @endif

                                @if($managerConflictCount == 0 && $managerPendingCount == 0)
                                    <div class="p-6 text-center text-gray-400 text-xs italic">
                                        No active alerts. All requests resolved!
                                    </div>
                                @endif
                            @else
                                @foreach($employeeRevisedShifts as $revShift)
                                    <a href="{{ route('schedule') }}" @click="markEmployeeRead()" class="p-3 hover:bg-gray-50 flex gap-3 transition">
                                        <span class="bg-blue-100 text-blue-600 p-2 rounded-lg h-fit">🗓️</span>
                                        <div>
                                            <div class="font-medium text-xs text-gray-900">Schedule Updated</div>
                                            <p class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($revShift->date)->format('M d, Y') }} •
                                                {{ \Carbon\Carbon::parse($revShift->start_time)->format('g:i A') }}–{{ \Carbon\Carbon::parse($revShift->end_time)->format('g:i A') }}
                                                @if($revShift->station)
                                                    ({{ $revShift->station }})
                                                @endif
                                            </p>
                                            <span class="text-[10px] text-blue-600 font-semibold mt-1 inline-block">View My Schedule &rarr;</span>
                                        </div>
                                    </a>
                                @endforeach

                                @foreach($employeeRequests as $req)
                                    <a href="{{ route('requests') }}" @click="markEmployeeRead()" class="p-3 hover:bg-gray-50 flex gap-3 transition">
                                        <span class="p-2 rounded-lg h-fit {{ $req->status == 'Approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                            {{ $req->status == 'Approved' ? '✅' : '❌' }}
                                        </span>
                                        <div>
                                            <div class="font-medium text-xs text-gray-900">Request {{ $req->status }}</div>
                                            <p class="text-xs text-gray-500">Your shift change request has been {{ strtolower($req->status) }}.</p>
                                            <span class="text-[10px] text-blue-600 font-semibold mt-1 inline-block">View Requests &rarr;</span>
                                        </div>
                                    </a>
                                @endforeach

                                @if($employeeRevisedShifts->isEmpty() && $employeeRequests->isEmpty())
                                    <div class="p-6 text-center text-gray-400 text-xs italic">
                                        No new personal notifications.
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <!-- User Profile Pill -->
                <div class="flex items-center gap-2 sm:gap-3 border-l pl-2 sm:pl-4 border-gray-200 min-w-0">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                        {{ substr(auth()->user()->name ?? 'User', 0, 2) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs sm:text-sm font-semibold leading-tight truncate max-w-[85px] sm:max-w-[160px]">{{ auth()->user()->name ?? 'Guest' }}</div>
                        <div class="hidden sm:block text-xs text-gray-500 font-medium truncate">
                            @if(auth()->user()->role === 'manager')
                                Manager
                            @elseif(auth()->user()->role === 'admin')
                                Store Administrator
                            @else
                                @php
                                    $todayShiftForUser = \App\Models\Shift::where('user_id', auth()->id())
                                                        ->where('date', now()->toDateString())
                                                        ->first();
                                @endphp
                                @if($todayShiftForUser)
                                    {{ $todayShiftForUser->staff_category }}
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="p-4 sm:p-6 2xl:p-8 flex-1 w-full min-w-0">
            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->has('branch'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ $errors->first('branch') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            let mobileOpen = false;
            let desktopCollapsed = false;

            function getSidebar() {
                return document.getElementById('worksync-sidebar');
            }

            function getBackdrop() {
                return document.getElementById('worksync-backdrop');
            }

            function applySidebarState() {
                const aside = getSidebar();
                const backdrop = getBackdrop();
                if (!aside) return;

                if (window.innerWidth < 768) {
                    aside.style.width = '16rem';
                    aside.style.padding = '1rem';
                    aside.style.overflow = '';
                    aside.style.transform = mobileOpen ? 'translateX(0px)' : 'translateX(-100%)';
                    if (backdrop) {
                        backdrop.classList.toggle('hidden', !mobileOpen);
                    }
                } else {
                    if (backdrop) backdrop.classList.add('hidden');
                    aside.style.transform = 'none';
                    if (desktopCollapsed) {
                        aside.style.width = '0px';
                        aside.style.padding = '0px';
                        aside.style.overflow = 'hidden';
                    } else {
                        aside.style.width = '16rem';
                        aside.style.padding = '1rem';
                        aside.style.overflow = '';
                    }
                }
            }

            window.toggleWorkSyncSidebar = function () {
                if (window.innerWidth < 768) {
                    mobileOpen = !mobileOpen;
                } else {
                    desktopCollapsed = !desktopCollapsed;
                }
                applySidebarState();
            };

            window.closeWorkSyncMobileSidebar = function () {
                mobileOpen = false;
                applySidebarState();
            };

            window.closeOrCollapseSidebar = function () {
                if (window.innerWidth < 768) {
                    mobileOpen = false;
                } else {
                    desktopCollapsed = !desktopCollapsed;
                }
                applySidebarState();
            };

            window.addEventListener('resize', applySidebarState);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && mobileOpen) {
                    mobileOpen = false;
                    applySidebarState();
                }
            });

            document.addEventListener('DOMContentLoaded', applySidebarState);
            applySidebarState();
        })();
    </script>
</body>
</html>