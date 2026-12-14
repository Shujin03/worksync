<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\ShiftRequest;
use App\Support\BranchContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShiftRequestController extends Controller
{
    // Ipakita ang mga requests sa empleyado
    public function index()
    {
        $requests = ShiftRequest::where('user_id', Auth::id())->latest()->get();
        return view('requests.index', compact('requests'));
    }

    // I-save ang bag-ong request gikan sa modal form
    public function store(Request $request)
    {
        $request->validate([
            'request_type' => 'required|string',
            'target_date' => 'required|date',
            'reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();
        $data = [
            'user_id' => Auth::id(),
            'request_type' => $request->request_type,
            'target_date' => $request->target_date,
            'reason' => $request->reason,
            'status' => 'Pending Review',
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('shift_requests', 'branch')) {
            $data['branch'] = $user?->branch ?: BranchContext::activeBranch($user);
        }

        ShiftRequest::create($data);

        return redirect()->back()->with('success', 'Request submitted successfully!');
    }

    // (Para sa Manager/Admin POV) Ipakita requests nga sakop sa active branch
    public function managerIndex()
    {
        $activeBranch = BranchContext::activeBranch();

        $allRequests = BranchContext::scopeShiftRequests(
            ShiftRequest::with('user')->latest(),
            $activeBranch
        )->get();

        return view('manager.requests.index', compact('allRequests', 'activeBranch'));
    }

    // I-update sa manager/admin ang status (Approved / Rejected) + apply schedule update
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $activeBranch = BranchContext::activeBranch();

        $shiftRequest = BranchContext::scopeShiftRequests(
            ShiftRequest::whereKey($id),
            $activeBranch
        )->firstOrFail();

        DB::transaction(function () use ($request, $shiftRequest) {
            $shiftRequest->status = $request->input('status');
            $shiftRequest->save();

            $type = strtolower((string) $shiftRequest->request_type);
            $isLeaveOrTimeOff = str_contains($type, 'leave') || str_contains($type, 'time off') || str_contains($type, 'time-off');

            if ($shiftRequest->status === 'Approved' && $isLeaveOrTimeOff && $shiftRequest->target_date) {
                Shift::where('user_id', $shiftRequest->user_id)
                    ->whereDate('date', Carbon::parse($shiftRequest->target_date)->toDateString())
                    ->delete();
            }
        });

        $message = $shiftRequest->status === 'Approved'
            ? 'Request approved and schedule updated!'
            : 'Request rejected.';

        return redirect()->back()->with('success', $message);
    }
}