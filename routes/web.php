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
use App\Models\Shift;
use App\Models\ShiftRequest;
use App\Models\User;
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

            return view('home.manager', compact(
                'totalEmployees',
                'scheduledShiftsCount',
                'pendingRequestsCount',
                'todaysSchedule',
                'activeBranch'
            ));
        }

        // Default: Render Employee Dashboard
        $upcomingShifts = Shift::where('user_id', $user->id)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->get();

        $nextShift = $upcomingShifts->first();
        $shiftCount = $upcomingShifts->count();

        // I-filter ang pending requests para sa nag-login ra nga empleyado
        $pendingRequestsCount = ShiftRequest::where('user_id', $user->id)
            ->where('status', 'Pending Review')
            ->count();

        return view('home.index', compact('nextShift', 'shiftCount', 'upcomingShifts', 'pendingRequestsCount', 'activeBranch'));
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

        // Team Schedule Matrix (Read-only para makita sa empleyado kinsa ilang mga kakuyog)
        Route::get('/team-schedule', [ShiftController::class, 'masterSchedule'])->name('team.schedule');

        // CONTROLLER-DRIVEN AVAILABILITY & STUDY LOAD ROUTES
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

        // Master Schedule Matrix View para sa Manager ug Admin
        Route::get('/manager/master-schedule', [ShiftController::class, 'masterSchedule'])->name('manager.master-schedule');

        // Attendance Tracker & Reports Routes
        Route::get('/manager/attendance', [AttendanceController::class, 'index'])->name('manager.attendance');
        Route::get('/manager/reports', [AttendanceController::class, 'reports'])->name('manager.reports');

        // Edit & Delete shift routes:
        Route::put('/shifts/{shift}', [ShiftController::class, 'update'])->name('shifts.update');
        Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy'])->name('shifts.destroy');

        // Manager Availability View & Approval
        Route::get('/manager/availability', [AvailabilityController::class, 'managerIndex'])->name('manager.availability');
        Route::patch('/manager/availability/{availability}/approval', [AvailabilityController::class, 'approveAvailability'])->name('manager.availability.approval');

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