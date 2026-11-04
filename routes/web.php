<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manager\RequestController as ManagerRequestController;
use App\Http\Controllers\ShiftRequestController;
use App\Http\Controllers\ShiftController; // Inimport ang ating bagong ShiftController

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
        return view('home.index');
    })->name('home');

    Route::get('/dashboard', function () {
        return view('home.index');
    })->name('dashboard');

    // ----------------------------------------------------
    // EMPLOYEE PORTAL (Employee, Manager, Admin)
    // ----------------------------------------------------
    Route::middleware(['role:employee,manager,admin'])->group(function () {
        Route::get('/schedule', function () {
            return view('schedule.index');
        })->name('schedule');

        Route::get('/availability', function () {
            return view('availability.index');
        })->name('availability');

        // CONTROLLER-DRIVEN REQUESTS ROUTES
        Route::get('/requests', [ShiftRequestController::class, 'index'])->name('requests');
        Route::post('/requests', [ShiftRequestController::class, 'store'])->name('requests.store');

        Route::get('/attendance', function () {
            return view('attendance.index');
        })->name('attendance');
    });

    // ----------------------------------------------------
    // MANAGER PORTAL (Manager & Admin Only)
    // ----------------------------------------------------
    Route::middleware(['role:manager,admin'])->group(function () {
        // Ginamit na natin ang ShiftController para sa Management Schedule View at Store Action
        Route::get('/manager/schedules', [ShiftController::class, 'index'])->name('manager.schedules');
        Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');

        // ShiftRequestController para sa Manager Requests
        Route::get('/manager/requests', [ShiftRequestController::class, 'managerIndex'])->name('manager.requests');
        Route::patch('/manager/requests/{id}', [ShiftRequestController::class, 'updateStatus'])->name('manager.requests.update');
    });

    // ----------------------------------------------------
    // ADMIN PORTAL (Admin Only)
    // ----------------------------------------------------
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    });

    // Profile Routes (Connected to ProfileController)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';