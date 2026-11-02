<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShiftRequest;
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
        // Ipakita ang tanang requests o i-filter sa 'Pending Review' kung gusto nimo mawala sila inig-approve
        $allRequests = ShiftRequest::with('user')->latest()->get();
        return view('manager.requests.index', compact('allRequests'));
    }

    // I-update sa manager ang status (Approved / Rejected)
    public function updateStatus(Request $request, $id)
    {
    $shiftRequest = ShiftRequest::findOrFail($id);
    $shiftRequest->status = $request->input('status'); // 'Approved' o 'Rejected'
    $shiftRequest->save();

    return redirect()->back()->with('success', 'Request status updated successfully!');
}
}