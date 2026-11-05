<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::with('user')->orderBy('date', 'asc')->get();
        $users = User::all();

        return view('manager.schedules', compact('shifts', 'users'));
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

        $shift->update([
            'user_id'    => $request->user_id,
            'station'    => $request->station,
            'date'       => $request->date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'shift_type' => $request->shift_type ?? 'Regular',
            'status'     => $request->status,
        ]);

        return redirect()->route('manager.schedules')->with('success', 'Shift successfully updated!');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()->route('manager.schedules')->with('success', 'Shift successfully deleted!');
    }
}