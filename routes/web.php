<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Support\BranchContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manager\RequestController as ManagerRequestController;
use App\Http\Controllers\Manager\EmployeeController;
use App\Http\Controllers\ShiftRequestController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\ConflictController;
use App\Http\Controllers\AttendanceController as EmployeeAttendanceController;
use App\Models\AttendanceRecord;
use App\Models\Shift;
use App\Models\ShiftRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Manager\AttendanceController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authenticated Routes Group
Route::middleware(['auth', 'verified'])->group(function () {

    // ----------------------------------------------------
    // COMMON ROUTES (Accessible by All Roles)
    // ----------------------------------------------------
    Route::get('/home', function () {
        $user = Auth::user();
        $activeBranch = BranchContext::activeBranch($user);

        // Role check: Render Manager Dashboard for Manager/Admin
        if (in_array($user->role, ['manager', 'admin'])) {
            $today = now()->toDateString();

            // Fetch total registered employees for active branch
            $totalEmployees = BranchContext::scopeUsers(
                User::where('role', 'employee'),
                $activeBranch
            )->count();

            // Fetch scheduled shifts for today in active branch
            $todayShifts = BranchContext::scopeShifts(
                Shift::where('date', $today),
                $activeBranch
            )->get();
            $scheduledShiftsCount = $todayShifts->count();

            // Fetch pending shift requests count in active branch
            $pendingRequestsCount = BranchContext::scopeShiftRequests(
                ShiftRequest::where('status', 'Pending Review'),
                $activeBranch
            )->count();

            // Fetch today's schedule list with user details in active branch
            $todaysSchedule = BranchContext::scopeShifts(
                Shift::with('user')->where('date', $today),
                $activeBranch
            )->get();

            // Dynamic Attendance Rate for active branch
            $branchAttendanceQuery = AttendanceRecord::whereHas('user', function ($q) use ($activeBranch) {
                BranchContext::scopeUsers($q, $activeBranch);
            });

            $totalRecords = (clone $branchAttendanceQuery)->count();
            $presentCount = (clone $branchAttendanceQuery)
                ->whereIn('status', ['Present', 'On Time', 'Late'])
                ->count();

            $attendanceRate = $totalRecords > 0
                ? round(($presentCount / $totalRecords) * 100, 1)
                : 0;

            $currentWeekStart = now()->startOfWeek()->toDateString();
            $currentWeekEnd   = now()->endOfWeek()->toDateString();
            $lastWeekStart    = now()->subWeek()->startOfWeek()->toDateString();
            $lastWeekEnd      = now()->subWeek()->endOfWeek()->toDateString();

            $currTotal = (clone $branchAttendanceQuery)
                ->whereBetween('date', [$currentWeekStart, $currentWeekEnd])
                ->count();
            $currPresent = (clone $branchAttendanceQuery)
                ->whereBetween('date', [$currentWeekStart, $currentWeekEnd])
                ->whereIn('status', ['Present', 'On Time', 'Late'])
                ->count();

            $prevTotal = (clone $branchAttendanceQuery)
                ->whereBetween('date', [$lastWeekStart, $lastWeekEnd])
                ->count();
            $prevPresent = (clone $branchAttendanceQuery)
                ->whereBetween('date', [$lastWeekStart, $lastWeekEnd])
                ->whereIn('status', ['Present', 'On Time', 'Late'])
                ->count();

            if ($currTotal > 0 && $prevTotal > 0) {
                $currRate = round(($currPresent / $currTotal) * 100, 1);
                $prevRate = round(($prevPresent / $prevTotal) * 100, 1);
                $attendanceRateDiff = round($currRate - $prevRate, 1);
            } else {
                $attendanceRateDiff = null;
            }

            return view('home.manager', compact(
                'totalEmployees',
                'scheduledShiftsCount',
                'pendingRequestsCount',
                'todaysSchedule',
                'attendanceRate',
                'attendanceRateDiff',
                'activeBranch'
            ));
        }

        // Default: Render Employee Dashboard
        $now = Carbon::now('Asia/Manila');
        $todayStr = $now->toDateString();
        $yesterdayStr = $now->copy()->subDay()->toDateString();

        $upcomingShifts = Shift::where('user_id', $user->id)
            ->where('date', '>=', $todayStr)
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        $shiftCount = $upcomingShifts->count();

        // Find current/today shift and next upcoming shift, including overnight/GY shifts
        $candidateShifts = Shift::where('user_id', $user->id)
            ->whereBetween('date', [$yesterdayStr, $now->copy()->addDays(14)->toDateString()])
            ->orderBy('date')
            ->orderBy('start_time')
            ->orderBy('id')
            ->get();

        $todayShift = null;
        $nextShift = null;

        foreach ($candidateShifts as $shift) {
            $shiftDate = Carbon::parse($shift->date)->toDateString();
            $start = Carbon::parse($shiftDate . ' ' . $shift->start_time, 'Asia/Manila');
            $end = Carbon::parse($shiftDate . ' ' . $shift->end_time, 'Asia/Manila');

            if ($end->lte($start)) {
                $end->addDay();
            }

            if (!$todayShift && $now->betweenIncluded($start->copy()->subHours(2), $end)) {
                $todayShift = $shift;
            }

            if (!$nextShift && $end->gte($now)) {
                $nextShift = $shift;
            }
        }

        if (!$nextShift) {
            $nextShift = $upcomingShifts->first();
        }

        // Check if the employee has an active (open) clock-in without a time_out yet
        $activeAttendance = AttendanceRecord::where('user_id', $user->id)
            ->whereNull('time_out')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();

        if ($activeAttendance) {
            $currentShiftStatus = ($activeAttendance->status === 'Late')
                ? 'Active (Late)'
                : 'Active & On Time';
        } elseif ($todayShift) {
            $shiftStart = Carbon::parse(Carbon::parse($todayShift->date)->toDateString() . ' ' . $todayShift->start_time, 'Asia/Manila');
            $currentShiftStatus = $now->lt($shiftStart)
                ? 'Scheduled Today (Upcoming)'
                : 'Scheduled Today';
        } elseif ($nextShift) {
            $currentShiftStatus = 'Upcoming Shift';
        } else {
            $currentShiftStatus = 'No Shift Assigned';
        }

        // Filter pending requests for the logged-in employee
        $pendingRequestsCount = ShiftRequest::where('user_id', $user->id)
            ->where('status', 'Pending Review')
            ->count();

        // Calculate Scheduled Hours strictly from assigned Shift records
        $weekStart = $now->copy()->startOfWeek()->toDateString();
        $weekEnd   = $now->copy()->endOfWeek()->toDateString();
        $prevWeekStart = $now->copy()->subWeek()->startOfWeek()->toDateString();
        $prevWeekEnd   = $now->copy()->subWeek()->endOfWeek()->toDateString();

        $calcShiftHours = function ($shifts): float {
            $minutes = 0;
            foreach ($shifts as $s) {
                if (!$s->date || !$s->start_time || !$s->end_time) {
                    continue;
                }
                $d = Carbon::parse($s->date)->toDateString();
                $start = Carbon::parse($d . ' ' . $s->start_time, 'Asia/Manila');
                $end = Carbon::parse($d . ' ' . $s->end_time, 'Asia/Manila');
                if ($end->lte($start)) {
                    $end->addDay();
                }
                $minutes += $start->diffInMinutes($end);
            }
            return round($minutes / 60, 1);
        };

        $scheduledHours = $calcShiftHours(
            Shift::where('user_id', $user->id)->whereBetween('date', [$weekStart, $weekEnd])->get()
        );
        $lastWeekScheduledHours = $calcShiftHours(
            Shift::where('user_id', $user->id)->whereBetween('date', [$prevWeekStart, $prevWeekEnd])->get()
        );
        $scheduledHoursDiff = round($scheduledHours - $lastWeekScheduledHours, 1);

        // Dynamic Attendance Rate (Last 30 days) for logged-in employee
        $thirtyDaysAgo = $now->copy()->subDays(30)->toDateString();
        $empRecords = AttendanceRecord::where('user_id', $user->id)
            ->where('date', '>=', $thirtyDaysAgo)
            ->get();

        $empTotal = $empRecords->count();
        $empPresent = $empRecords->whereIn('status', ['Present', 'On Time', 'Late'])->count();
        $attendanceRate = $empTotal > 0 ? round(($empPresent / $empTotal) * 100, 1) : 0;

        return view('home.index', compact(
            'nextShift',
            'todayShift',
            'activeAttendance',
            'currentShiftStatus',
            'shiftCount',
            'upcomingShifts',
            'pendingRequestsCount',
            'scheduledHours',
            'scheduledHoursDiff',
            'attendanceRate',
            'activeBranch'
        ));
    })->name('home');

    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

    Route::post('/branch/switch', function (Request $request) {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            $assignedBranch = BranchContext::activeBranch($user);
            session(['active_branch' => $assignedBranch]);

            return redirect()->back()->withErrors([
                'branch' => 'Only the Admin can switch across branches. Your account is assigned to ' . $assignedBranch . '.',
            ]);
        }

        $request->validate([
            'branch' => ['required', 'string', 'in:JB Lapu Lapu,JB Centro,JB Briones'],
        ]);

        session(['active_branch' => $request->branch]);

        return redirect()->back()->with('success', 'Switched active branch to ' . $request->branch . '.');
    })->name('branch.switch');

    // ----------------------------------------------------
    // EMPLOYEE PORTAL (Employee, Manager, Admin)
    // ----------------------------------------------------
    Route::middleware(['role:employee,manager,admin'])->group(function () {
        Route::get('/schedule', function () {
            $upcomingShifts = Shift::where('user_id', auth()->id())
                ->orderBy('date', 'asc')
                ->get();

            return view('schedule.index', compact('upcomingShifts'));
        })->name('schedule');

        // Team Schedule Matrix
        Route::get('/team-schedule', [ShiftController::class, 'masterSchedule'])->name('team.schedule');

        // CONTROLLER-DRIVEN AVAILABILITY ROUTES
        Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability');
        Route::post('/availability', [AvailabilityController::class, 'store'])->name('availability.store');
        Route::post('/availability/study-load', [AvailabilityController::class, 'storeStudyLoad'])->name('availability.study-load.store');
        Route::delete('/availability/study-load/{studyLoad}', [AvailabilityController::class, 'destroyStudyLoad'])->name('availability.study-load.destroy');

        // CONTROLLER-DRIVEN REQUESTS ROUTES
        Route::get('/requests', [ShiftRequestController::class, 'index'])->name('requests');
        Route::post('/requests', [ShiftRequestController::class, 'store'])->name('requests.store');

        // CONTROLLER-DRIVEN EMPLOYEE ATTENDANCE ROUTES
        Route::get('/attendance', [EmployeeAttendanceController::class, 'index'])->name('attendance');
        Route::post('/attendance/punch', [EmployeeAttendanceController::class, 'punch'])->name('attendance.punch');
    });

    // ----------------------------------------------------
    // MANAGER PORTAL (Manager & Admin Only)
    // ----------------------------------------------------
    Route::middleware(['role:manager,admin'])->group(function () {
        // Shift Management Schedule View & Store Action
        Route::get('/manager/schedules', [ShiftController::class, 'index'])->name('manager.schedules');
        Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');

        // Master Schedule Matrix View
        Route::get('/manager/master-schedule', [ShiftController::class, 'masterSchedule'])->name('manager.master-schedule');

        // Attendance Tracker & Reports Routes
        Route::get('/manager/attendance', [AttendanceController::class, 'index'])->name('manager.attendance');
        Route::get('/manager/reports', [AttendanceController::class, 'reports'])->name('manager.reports');

        // Edit & Delete shift routes
        Route::put('/shifts/{shift}', [ShiftController::class, 'update'])->name('shifts.update');
        Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy'])->name('shifts.destroy');

        // Manager Availability View
        Route::get('/manager/availability', [AvailabilityController::class, 'managerIndex'])->name('manager.availability');
        Route::patch('/manager/availability/{availability}/approval', [AvailabilityController::class, 'approveAvailability'])->name('manager.availability.approve');

        // Shift Requests Management
        Route::get('/manager/requests', [ShiftRequestController::class, 'managerIndex'])->name('manager.requests');
        Route::patch('/manager/requests/{id}', [ShiftRequestController::class, 'updateStatus'])->name('manager.requests.update');

        // Conflicts Management Route
        Route::get('/manager/conflicts', [ConflictController::class, 'index'])->name('manager.conflicts');

        // Employees List Management Routes
        Route::get('/manager/employees', [EmployeeController::class, 'index'])->name('manager.employees.index');
        Route::get('/manager/employees/{user}', [EmployeeController::class, 'show'])->name('manager.employees.show');
    });

    // ----------------------------------------------------
    // ADMIN PORTAL (Admin Only)
    // ----------------------------------------------------
Route::middleware(['role:admin'])->group(function () {
    Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.updateStatus');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::patch('/users/{user}/branch', [UserController::class, 'updateBranch'])->name('users.updateBranch');
});

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';