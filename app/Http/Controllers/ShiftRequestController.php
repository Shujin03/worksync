<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ShiftRequest;
use App\Models\Shift;
use Illuminate\Support\Facades\Auth;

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

        ShiftRequest::create([
            'user_id' => Auth::id(),
            'request_type' => $request->request_type,
            'target_date' => $request->target_date,
            'reason' => $request->reason,
            'status' => 'Pending Review',
        ]);

        return redirect()->back()->with('success', 'Request submitted successfully!');
    }

    // (Para sa Manager POV) Ipakita tanang requests sa mga empleyado
    public function managerIndex()
    {
        $allRequests = ShiftRequest::with('user')->latest()->get();
        return view('manager.requests.index', compact('allRequests'));
    }

    // I-update sa manager ang status (Approved / Rejected) + apply schedule update
public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $shiftRequest = ShiftRequest::findOrFail($id);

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