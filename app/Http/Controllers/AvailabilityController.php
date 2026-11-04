<?php

namespace App\Http\Controllers;

use App\Models\UserAvailability;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    // Employee View: Display current user's availability
    public function index()
    {
        $userId = Auth::id();
        $availabilities = UserAvailability::where('user_id', $userId)
            ->get()
            ->keyBy('day_of_week');

        return view('availability.index', compact('availabilities'));
    }

    // Employee Store: Save or update weekly availability
    public function store(Request $request)
    {
        $userId = Auth::id();
        $availabilityData = $request->input('availability', []);

        foreach ($availabilityData as $day => $data) {
            $isAvailable = isset($data['active']) && $data['active'] == '1';

            UserAvailability::updateOrCreate(
                [
                    'user_id' => $userId,
                    'day_of_week' => $day,
                ],
                [
                    'is_available' => $isAvailable,
                    'start_time' => $isAvailable ? ($data['start'] ?? '08:00') : null,
                    'end_time' => $isAvailable ? ($data['end'] ?? '17:00') : null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Weekly availability successfully updated!');
    }

    // Manager/Admin View: View all employees' availabilities
    public function managerIndex()
    {
        $users = User::with('availabilities')->where('role', 'employee')->get();
        return view('manager.availability', compact('users'));
    }
}