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
            'user_id'    => 'required|exists:users,id',
            'station'    => 'required|string|max:255',
            'date'       => 'required|date',
            'start_time' => 'required',
            'end_time'   => 'required',
            'shift_type' => 'nullable|string',
            'status'     => 'required|string',
        ]);

        Shift::create([
            'user_id'    => $request->user_id,
            'station'    => $request->station,
            'date'       => $request->date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'shift_type' => $request->shift_type ?? 'Regular',
            'status'     => $request->status,
        ]);

        return redirect()->back()->with('success', 'Shift successfully created!');
    }

public function update(Request $request, Shift $shift)
{
    $request->validate([
        'user_id'    => 'required|exists:users,id',
        'station'    => 'required|string|max:255',
        'date'       => 'required|date',
        'start_time' => 'required',
        'end_time'   => 'required',
        'shift_type' => 'nullable|string',
        'status'     => 'required|string',
    ]);

    $newUserId = (int) $request->user_id;
    $newStation = trim((string) $request->station);
    $newDate = Carbon::parse($request->date)->toDateString();
    $newStartTime = Carbon::parse($request->start_time)->format('H:i:s');
    $newEndTime = Carbon::parse($request->end_time)->format('H:i:s');
    $newShiftType = $request->shift_type ?? 'Regular';
    $newStatus = $request->status;

    $oldDate = $shift->date ? Carbon::parse($shift->date)->toDateString() : null;
    $oldStartTime = $shift->start_time ? Carbon::parse($shift->start_time)->format('H:i:s') : null;
    $oldEndTime = $shift->end_time ? Carbon::parse($shift->end_time)->format('H:i:s') : null;

    $scheduleChanged =
        (int) $shift->user_id !== $newUserId ||
        trim((string) $shift->station) !== $newStation ||
        $oldDate !== $newDate ||
        $oldStartTime !== $newStartTime ||
        $oldEndTime !== $newEndTime;

    $updateData = [
        'user_id'    => $newUserId,
        'station'    => $newStation,
        'date'       => $newDate,
        'start_time' => $newStartTime,
        'end_time'   => $newEndTime,
        'shift_type' => $newShiftType,
        'status'     => $newStatus,
    ];

    if ($scheduleChanged) {
        $updateData['schedule_revised_at'] = Carbon::now();
    }

    $shift->update($updateData);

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

        // Kuhaon ang start date sa semana (default karong semanaha)
        $startDate = $request->input('date')
            ? Carbon::parse($request->input('date'))->startOfWeek()
            : Carbon::now()->startOfWeek();

        $endDate = (clone $startDate)->endOfWeek();

        // Kuhaon ang shifts sulod sa semana sa active branch kauban ang user details
        $shifts = BranchContext::scopeShifts(
            Shift::with('user')
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()]),
            $activeBranch
        )->get();

        // Kuhaon ang mga empleyado sa active branch
        $employees = BranchContext::scopeUsers(
            User::where('role', 'employee'),
            $activeBranch
        )->get();

        return view('manager.master-schedule', compact('employees', 'startDate', 'endDate', 'shifts', 'activeBranch'));
    }
}