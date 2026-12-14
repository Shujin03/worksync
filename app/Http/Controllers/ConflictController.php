<?php

namespace App\Http\Controllers;

use App\Models\SchoolSchedule;
use App\Models\Shift;
use App\Models\UserAvailability;
use App\Support\BranchContext;
use Carbon\Carbon;

class ConflictController extends Controller
{
    public static function detectConflicts(?string $branch = null): array
    {
        $activeBranch = $branch ?? BranchContext::activeBranch();

        $shifts = BranchContext::scopeShifts(
            Shift::with('user'),
            $activeBranch
        )->get();

        $conflicts = [];

        foreach ($shifts as $shift) {
            $user = $shift->user;
            if (!$user) {
                continue;
            }

            $shiftDate = Carbon::parse($shift->date);
            $dayName = $shiftDate->format('l'); // Monday, Tuesday, etc.

            $shiftStart = $shift->start_time ? Carbon::parse($shift->start_time)->format('H:i:s') : null;
            $shiftEnd = $shift->end_time ? Carbon::parse($shift->end_time)->format('H:i:s') : null;

            // 1. Check Availability Conflict (Marked Unavailable / Off)
            $availability = UserAvailability::where('user_id', $user->id)
                ->where('day_of_week', $dayName)
                ->first();

            // Kung walay record, default available (08:00:00 - 17:00:00)
            $isAvailable = $availability ? (bool) $availability->is_available : true;

            if (!$isAvailable) {
                $conflicts[] = [
                    'shift' => $shift,
                    'user' => $user,
                    'conflict_type' => 'Marked Unavailable',
                    'details' => "Employee marked {$dayName} as Unavailable/Off.",
                ];
                continue;
            }

            // 2. Check Time Overlap batok sa Availability Hours (o default 08:00 - 17:00)
            $availStart = ($availability && $availability->start_time)
                ? Carbon::parse($availability->start_time)->format('H:i:s')
                : '08:00:00';
            $availEnd = ($availability && $availability->end_time)
                ? Carbon::parse($availability->end_time)->format('H:i:s')
                : '17:00:00';

            if ($shiftStart && $shiftEnd && ($shiftStart < $availStart || $shiftEnd > $availEnd)) {
                $conflicts[] = [
                    'shift' => $shift,
                    'user' => $user,
                    'conflict_type' => 'Outside Available Hours',
                    'details' => "Shift time (" . Carbon::parse($shiftStart)->format('g:i A') . " - " . Carbon::parse($shiftEnd)->format('g:i A') . ") exceeds available hours (" . Carbon::parse($availStart)->format('g:i A') . " - " . Carbon::parse($availEnd)->format('g:i A') . ").",
                ];
            }

            // 3. Check School Schedule Overlap
            $schoolSchedules = SchoolSchedule::where('user_id', $user->id)
                ->where('day_of_week', $dayName)
                ->get();

            foreach ($schoolSchedules as $school) {
                $schoolStart = $school->start_time ? Carbon::parse($school->start_time)->format('H:i:s') : null;
                $schoolEnd = $school->end_time ? Carbon::parse($school->end_time)->format('H:i:s') : null;

                if ($shiftStart && $shiftEnd && $schoolStart && $schoolEnd && ($shiftStart < $schoolEnd && $shiftEnd > $schoolStart)) {
                    $conflicts[] = [
                        'shift' => $shift,
                        'user' => $user,
                        'conflict_type' => 'School Schedule Overlap',
                        'details' => "School Class: " . Carbon::parse($schoolStart)->format('g:i A') . " - " . Carbon::parse($schoolEnd)->format('g:i A'),
                    ];
                }
            }
        }

        return $conflicts;
    }

    public function index()
    {
        $activeBranch = BranchContext::activeBranch();
        $conflicts = self::detectConflicts($activeBranch);

        return view('manager.conflicts', compact('conflicts', 'activeBranch'));
    }
}