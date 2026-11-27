<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // Para sa Attendance Logs (Time-in / Time-out)
    public function index(Request $request)
    {
        $date = $request->input('date');
        $search = $request->input('search');

        $records = AttendanceRecord::with('user')
            ->when($date, function ($query, $date) {
                return $query->whereDate('date', $date);
            })
            ->when($search, function ($query, $search) {
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('date', 'desc')
            ->orderBy('time_in', 'desc')
            ->paginate(10);

        $userIds = $records->pluck('user_id')->unique()->filter();
        $dates = $records->pluck('date')->map(function ($d) {
            return \Carbon\Carbon::parse($d)->toDateString();
        })->unique();

        $shiftsByKey = Shift::whereIn('user_id', $userIds)
            ->whereIn('date', $dates)
            ->get()
            ->keyBy(function ($shift) {
                return $shift->user_id . '_' . \Carbon\Carbon::parse($shift->date)->toDateString();
            });

        return view('manager.attendance.index', compact('records', 'date', 'search', 'shiftsByKey'));
    }

    // Para sa Attendance Reports & Rate
    public function reports()
    {
        $totalRecords = AttendanceRecord::count();
        $presentCount = AttendanceRecord::whereIn('status', ['Present', 'On Time', 'Late'])->count();
        $lateCount = AttendanceRecord::where('status', 'Late')->count();
        $absentCount = AttendanceRecord::where('status', 'Absent')->count();

        $attendanceRate = $totalRecords > 0 ? round(($presentCount / $totalRecords) * 100, 1) : 0;

        // Per-employee summary
        $employees = User::where('role', 'employee')->get()->map(function ($emp) {
            $empRecords = AttendanceRecord::where('user_id', $emp->id)->get();
            $total = $empRecords->count();
            $present = $empRecords->whereIn('status', ['Present', 'On Time', 'Late'])->count();
            $late = $empRecords->where('status', 'Late')->count();
            $absent = $empRecords->where('status', 'Absent')->count();

            $emp->total_logs = $total;
            $emp->present_count = $present;
            $emp->late_count = $late;
            $emp->absent_count = $absent;
            $emp->rate = $total > 0 ? round(($present / $total) * 100, 1) : 0;

            return $emp;
        });

        return view('manager.reports.index', compact(
            'totalRecords',
            'presentCount',
            'lateCount',
            'absentCount',
            'attendanceRate',
            'employees'
        ));
    }
}