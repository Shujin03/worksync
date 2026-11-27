<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Shift;
use App\Models\User;
use App\Support\BranchContext;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    private function scopeAttendanceByBranch($query, string $branch)
    {
        return $query->whereHas('user', function ($q) use ($branch) {
            BranchContext::scopeUsers($q, $branch);
        });
    }

    // Para sa Attendance Logs (Time-in / Time-out)
    public function index(Request $request)
    {
        $activeBranch = BranchContext::activeBranch();
        $date = $request->input('date');
        $search = $request->input('search');

        $records = $this->scopeAttendanceByBranch(
            AttendanceRecord::with('user'),
            $activeBranch
        )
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
            return Carbon::parse($d)->toDateString();
        })->unique();

        $shiftsByKey = BranchContext::scopeShifts(
            Shift::whereIn('user_id', $userIds)->whereIn('date', $dates),
            $activeBranch
        )
            ->get()
            ->keyBy(function ($shift) {
                return $shift->user_id . '_' . Carbon::parse($shift->date)->toDateString();
            });

        return view('manager.attendance.index', compact('records', 'date', 'search', 'shiftsByKey', 'activeBranch'));
    }

    // Para sa Attendance Reports & Rate
    public function reports()
    {
        $activeBranch = BranchContext::activeBranch();

        $baseQuery = $this->scopeAttendanceByBranch(AttendanceRecord::query(), $activeBranch);

        $totalRecords = (clone $baseQuery)->count();
        $presentCount = (clone $baseQuery)->whereIn('status', ['Present', 'On Time', 'Late'])->count();
        $lateCount = (clone $baseQuery)->where('status', 'Late')->count();
        $absentCount = (clone $baseQuery)->where('status', 'Absent')->count();

        $attendanceRate = $totalRecords > 0 ? round(($presentCount / $totalRecords) * 100, 1) : 0;

        // Per-employee summary filtered by active branch
        $employees = BranchContext::scopeUsers(
            User::where('role', 'employee'),
            $activeBranch
        )->get()->map(function ($emp) use ($activeBranch) {
            $empRecords = $this->scopeAttendanceByBranch(
                AttendanceRecord::where('user_id', $emp->id),
                $activeBranch
            )->get();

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
            'employees',
            'activeBranch'
        ));
    }
}