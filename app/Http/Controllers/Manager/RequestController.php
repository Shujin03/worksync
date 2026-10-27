<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    /**
     * Display pending shift and availability requests for managers.
     */
    public function index()
    {
        // For demonstration, we can pass mock request data or query your database requests table
        $requests = [
            (object)[
                'id' => 1,
                'employee_name' => 'Dunzel Lastimosa',
                'type' => 'Shift Swap',
                'details' => 'Requested to swap Friday 2 PM shift with Angela.',
                'status' => 'pending',
                'created_at' => '2 hours ago'
            ],
            (object)[
                'id' => 2,
                'employee_name' => 'Mark Cruz',
                'type' => 'Availability Change',
                'details' => 'Updated Wednesday evening availability for classes.',
                'status' => 'pending',
                'created_at' => 'Yesterday'
            ],
        ];

        return view('manager.requests.index', compact('requests'));
    }

    /**
     * Approve or reject a request.
     */
    public function update(Request $request, $id)
    {
        $action = $request->input('action'); // 'approve' or 'reject'

        // Add your database update logic here (e.g. RequestItem::find($id)->update(...))

        return redirect()->back()->with('success', "Request successfully " . ($action === 'approve' ? 'approved' : 'rejected') . ".");
    }
}