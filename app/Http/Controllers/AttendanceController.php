<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $todayShift = Shift::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        $todayRecord = AttendanceRecord::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->latest('id')
            ->first();

        $records = AttendanceRecord::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->take(15)
            ->get();

        $shiftsByDate = Shift::where('user_id', $user->id)
            ->whereIn('date', $records->pluck('date')->unique())
            ->get()
            ->keyBy('date');

        return view('attendance.index', compact(
            'todayShift',
            'todayRecord',
            'records',
            'shiftsByDate'
        ));
    }

    public function punch(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();
        $today = $now->toDateString();

        $todayRecord = AttendanceRecord::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->latest('id')
            ->first();

        if (!$todayRecord) {
            $shift = Shift::where('user_id', $user->id)
                ->where('date', $today)
                ->first();

            if (!$shift) {
                return redirect()->back()->with('error', 'You do not have a scheduled shift assigned for today. Please contact your manager.');
            }

            $allowEarly = (bool) ($shift->allow_early_clock_in ?? false);

            $status = 'Present';
            if ($shift->start_time) {
                $shiftStart = Carbon::parse($today . ' ' . $shift->start_time);
                $earliestClockIn = $shiftStart->copy()->subMinutes(5);

                if (!$allowEarly && $now->lt($earliestClockIn)) {
                    return redirect()->back()->with(
                        'error',
                        'Too early to clock in. You can clock in starting ' . $earliestClockIn->format('g:i A') . ' (5 mins before your ' . $shiftStart->format('g:i A') . ' shift).'
                    );
                }

                if ($now->gt($shiftStart->copy()->addMinutes(5))) {
                    $status = 'Late';
                }
            }

            $shiftTimeLabel = 'No Shift Assigned';
            if ($shift->start_time && $shift->end_time) {
                $shiftTimeLabel = Carbon::parse($shift->start_time)->format('g:i A') . ' – ' . Carbon::parse($shift->end_time)->format('g:i A');
            }

            AttendanceRecord::create([
                'user_id'    => $user->id,
                'date'       => $today,
                'shift_time' => $shiftTimeLabel,
                'time_in'    => $now->format('H:i:s'),
                'time_out'   => null,
                'status'     => $status,
            ]);

            return redirect()->back()->with('success', 'Timed in at ' . $now->format('g:i A') . ' (' . $status . ').');
        }

        if (is_null($todayRecord->time_out)) {
            $todayRecord->update([
                'time_out' => $now->format('H:i:s'),
            ]);

            return redirect()->back()->with('success', 'Timed out at ' . $now->format('g:i A') . '.');
        }

        return redirect()->back()->with('info', 'You have already completed your Time In and Time Out for today.');
    }
}