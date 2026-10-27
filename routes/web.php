<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manager\RequestController as ManagerRequestController;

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

    Route::get('/profile', function () {
        return view('availability.index'); 
    })->name('profile.edit');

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

        Route::get('/requests', function () {
            return view('requests.index'); 
        })->name('requests');

        Route::get('/attendance', function () {
            return view('attendance.index');
        })->name('attendance');
    });

    // ----------------------------------------------------
    // MANAGER PORTAL (Manager & Admin Only)
    // ----------------------------------------------------
    Route::middleware(['role:manager,admin'])->group(function () {
        Route::get('/manager/schedules', function () {
            return view('schedule.index');
        })->name('manager.schedules');

        // Controller-driven requests management page
        Route::get('/manager/requests', [ManagerRequestController::class, 'index'])->name('manager.requests');
        Route::post('/manager/requests/{id}', [ManagerRequestController::class, 'update'])->name('manager.requests.update');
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