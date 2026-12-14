<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use App\Support\BranchContext;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $activeBranch = BranchContext::activeBranch();

        $shifts = BranchContext::scopeShifts(
            Shift::with('user')->orderBy('date', 'asc'),
            $activeBranch
        )->get();

        $users = BranchContext::scopeUsers(
            User::orderBy('name'),
            $activeBranch
        )->get();

        return view('manager.schedules', compact('shifts', 'users', 'activeBranch'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'              => 'required|exists:users,id',
            'station'              => 'required|string|max:255',
            'date'                 => 'required|date',
            'start_time'           => 'required',
            'end_time'             => 'required',
            'shift_type'           => 'nullable|string',
            'status'               => 'required|string',
            'allow_early_clock_in' => 'nullable|boolean',
        ]);

        $shiftType = $request->shift_type ?? 'Regular';

        if ($errorMessage = $this->validateShiftTypeMatchesTime($shiftType, $request->start_time, $request->end_time)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['shift_type' => $errorMessage]);
        }

        Shift::create([
            'user_id'              => $request->user_id,
            'station'              => trim((string) $request->station),
            'date'                 => Carbon::parse($request->date)->toDateString(),
            'start_time'           => Carbon::parse($request->start_time)->format('H:i:s'),
            'end_time'             => Carbon::parse($request->end_time)->format('H:i:s'),
            'shift_type'           => $shiftType,
            'status'               => $request->status,
            'allow_early_clock_in' => $request->boolean('allow_early_clock_in'),
        ]);

        return redirect()->back()->with('success', 'Shift successfully created!');
    }

    public function update(Request $request, Shift $shift)
    {
        $request->validate([
            'user_id'              => 'nullable|exists:users,id',
            'station'              => 'required|string|max:255',
            'date'                 => 'required|date',
            'start_time'           => 'required',
            'end_time'             => 'required',
            'shift_type'           => 'nullable|string',
            'status'               => 'required|string',
            'allow_early_clock_in' => 'nullable|boolean',
        ]);

        $newShiftType = trim((string) ($request->shift_type ?: ($shift->shift_type ?? 'Regular')));

        if ($errorMessage = $this->validateShiftTypeMatchesTime($newShiftType, $request->start_time, $request->end_time)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['shift_type' => $errorMessage]);
        }

        $newUserId = (int) ($request->user_id ?: $shift->user_id);
        $newStation = trim((string) $request->station);
        $newDate = Carbon::parse($request->date)->toDateString();
        $newStartTime = Carbon::parse($request->start_time)->format('H:i:s');
        $newEndTime = Carbon::parse($request->end_time)->format('H:i:s');
        $newStatus = $request->status;
        $newAllowEarlyClockIn = $request->has('allow_early_clock_in')
            ? $request->boolean('allow_early_clock_in')
            : (bool) $shift->allow_early_clock_in;

        $oldDate = $shift->date ? Carbon::parse($shift->date)->toDateString() : null;
        $oldStartTime = $shift->start_time ? Carbon::parse($shift->start_time)->format('H:i:s') : null;
        $oldEndTime = $shift->end_time ? Carbon::parse($shift->end_time)->format('H:i:s') : null;
        $oldAllowEarlyClockIn = (bool) $shift->allow_early_clock_in;

        $scheduleChanged =
            (int) $shift->user_id !== $newUserId ||
            trim((string) $shift->station) !== $newStation ||
            $oldDate !== $newDate ||
            $oldStartTime !== $newStartTime ||
            $oldEndTime !== $newEndTime ||
            $oldAllowEarlyClockIn !== $newAllowEarlyClockIn;

        $updateData = [
            'user_id'              => $newUserId,
            'station'              => $newStation,
            'date'                 => $newDate,
            'start_time'           => $newStartTime,
            'end_time'             => $newEndTime,
            'shift_type'           => $newShiftType,
            'status'               => $newStatus,
            'allow_early_clock_in' => $newAllowEarlyClockIn,
        ];

        if ($scheduleChanged) {
            $updateData['schedule_revised_at'] = Carbon::now();
        }

        $shift->update($updateData);

        if ($request->filled('redirect_to') && $request->input('redirect_to') === 'conflicts') {
            return redirect()->route('manager.conflicts')->with('success', 'Shift updated and conflict re-checked!');
        }

        return redirect()->route('manager.schedules')->with('success', 'Shift successfully updated!');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()->route('manager.schedules')->with('success', 'Shift successfully deleted!');
    }

    public function masterSchedule(Request $request)
    {
        $activeBranch = BranchContext::activeBranch();

        // Get the start date of the week (defaults to current week)
        $startDate = $request->input('date')
            ? Carbon::parse($request->input('date'))->startOfWeek()
            : Carbon::now()->startOfWeek();

        $endDate = (clone $startDate)->endOfWeek();

        // Get shifts within the week for the active branch along with user details
        $shifts = BranchContext::scopeShifts(
            Shift::with('user')
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()]),
            $activeBranch
        )->get();

        // Get employees under the active branch
        $employees = BranchContext::scopeUsers(
            User::where('role', 'employee'),
            $activeBranch
        )->get();

        return view('manager.master-schedule', compact('employees', 'startDate', 'endDate', 'shifts', 'activeBranch'));
    }

    private function timeToMinutes(string $time): int
    {
        $parsed = Carbon::parse($time);
        $minutes = ((int) $parsed->format('H')) * 60 + (int) $parsed->format('i');

        // Treat 00:00 (midnight) end time as 24:00 (1440 minutes)
        return $minutes === 0 ? 1440 : $minutes;
    }

    private function validateShiftTypeMatchesTime(string $shiftType, string $startTime, string $endTime): ?string
    {
        $type = strtolower(trim($shiftType));

        if ($type === 'regular' || $type === '') {
            return null;
        }

        $startMinRaw = $this->timeToMinutes($startTime);
        $endMinRaw = $this->timeToMinutes($endTime);

        $startTod = $startMinRaw === 1440 ? 0 : $startMinRaw;
        $endTod = $endMinRaw === 1440 ? 0 : $endMinRaw;

        // Evening start (6:00 PM [1080] - 11:59 PM [1439]) and morning out (12:00 AM [0] - 11:59 AM [719])
        $isEveningToMorning = $startTod >= 1080 && $startTod < 1440 && $endTod < 720;

        $formattedRange = Carbon::parse($startTime)->format('g:i A') . ' – ' . Carbon::parse($endTime)->format('g:i A');

        if ($type === 'graveyard' || $type === 'gy') {
            if (!$isEveningToMorning) {
                return "Graveyard (GY) shift applies to schedules that start in the evening and end in the morning ({$formattedRange}).";
            }
            return null;
        }

        if ($isEveningToMorning) {
            return "Evening-to-morning schedules ({$formattedRange}) should be set as Graveyard (GY).";
        }

        $endMin = $endMinRaw;
        if ($endMin <= $startMinRaw) {
            $endMin += 1440;
        }

        if ($type === 'opening') {
            // Opening starts early morning (04:00 [240] - 07:30 [450]), allowing up to 12-hour shifts ending by 19:30 (7:30 PM)
            if ($startMinRaw < 240 || $startMinRaw > 450 || $endMin > 1170) {
                return "The selected Opening shift does not match the schedule time ({$formattedRange}).";
            }
        }

        if ($type === 'mid' || $type === 'mid shift') {
            // Mid typically starts between 07:30 (450) and 14:30 (870), ending by 22:30 (1350)
            if ($startMinRaw < 450 || $startMinRaw > 870 || $endMin > 1350) {
                return "The selected Mid shift does not match the schedule time ({$formattedRange}).";
            }
        }

        if ($type === 'closing') {
            // Closing typically starts at or after 14:00 (840) or ends late/midnight/early-next-day (22:00 [1320]+)
            if ($startMinRaw < 840 && $endMin < 1320) {
                return "The selected Closing shift does not match the schedule time ({$formattedRange}).";
            }
        }

        return null;
    }
}