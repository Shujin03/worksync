<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;
use App\Models\SchoolSchedule;
use App\Models\UserAvailability;
use Carbon\Carbon;

class ConflictController extends Controller
{
    public function index()
    {
        $shifts = Shift::with('user')->get();
        $conflicts = [];

        foreach ($shifts as $shift) {
            $user = $shift->user;
            if (!$user) continue;

            $shiftDate = Carbon::parse($shift->date);
            $dayName = $shiftDate->format('l'); // Monday, Tuesday, etc.

            // 1. Check Availability Conflict (Marked Unavailable / Off)
            $availability = UserAvailability::where('user_id', $user->id)
                ->where('day_of_week', $dayName)
                ->first();

            // Kung naka-record ang availability ug 'is_available' kay false (0)
            if ($availability && !$availability->is_available) {
                $conflicts[] = [
                    'shift' => $shift,
                    'user' => $user,
                    'conflict_type' => 'Marked Unavailable',
                    'details' => "Employee marked {$dayName} as Unavailable/Off.",
                ];
                continue; // Skip na sa sunod kung naay unavailable conflict na
            }

            // 2. Check Time Overlap batok sa Availability Hours (kung na-set ang start/end time ug naa sa gawas sa gi-set nga oras)
            if ($availability && $availability->is_available && $availability->start_time && $availability->end_time) {
                if ($shift->start_time < $availability->start_time || $shift->end_time > $availability->end_time) {
                    $conflicts[] = [
                        'shift' => $shift,
                        'user' => $user,
                        'conflict_type' => 'Outside Available Hours',
                        'details' => "Shift time (" . Carbon::parse($shift->start_time)->format('g:i A') . " - " . Carbon::parse($shift->end_time)->format('g:i A') . ") exceeds available hours (" . Carbon::parse($availability->start_time)->format('g:i A') . " - " . Carbon::parse($availability->end_time)->format('g:i A') . ").",
                    ];
                }
            }

            // 3. Check School Schedule Overlap
            $schoolSchedules = SchoolSchedule::where('user_id', $user->id)
                ->where('day_of_week', $dayName)
                ->get();

            foreach ($schoolSchedules as $school) {
                if ($shift->start_time < $school->end_time && $shift->end_time > $school->start_time) {
                    $conflicts[] = [
                        'shift' => $shift,
                        'user' => $user,
                        'conflict_type' => 'School Schedule Overlap',
                        'details' => "School Class: " . Carbon::parse($school->start_time)->format('g:i A') . " - " . Carbon::parse($school->end_time)->format('g:i A'),
                    ];
                }
            }
        }

        return view('manager.conflicts', compact('conflicts'));
    }
}