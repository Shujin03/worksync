<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserAvailability;
use App\Support\BranchContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller
{
    private const DAYS_OF_WEEK = [
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
        'Sunday',
    ];

    /**
     * Display a listing of all registered staff for the active branch.
     */
    public function index()
    {
        $activeBranch = BranchContext::activeBranch();
        $users = BranchContext::scopeUsers(
            User::orderBy('created_at', 'desc'),
            $activeBranch
        )->get();

        return view('users.index', compact('users', 'activeBranch'));
    }

    /**
     * Update the specified user's role and position.
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,manager,employee',
        ]);

        $position = match ($request->role) {
            'admin' => 'Store Administrator',
            'manager' => 'Branch Manager',
            default => 'Dining Staff',
        };

        $user->update([
            'role' => $request->role,
            'position' => $position,
        ]);

        return redirect()->back()->with('success', "Role for {$user->name} updated to " . ucfirst($request->role) . ".");
    }

    /**
     * Update the specified user's approval status and seed default 24-hour availability upon approval.
     */
    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending',
        ]);

        $user->update([
            'status' => $request->status,
        ]);

        if ($request->status === 'approved' && class_exists(UserAvailability::class) && Schema::hasTable('user_availabilities')) {
            foreach (self::DAYS_OF_WEEK as $day) {
                $defaults = [
                    'is_available' => true,
                    'start_time'   => '00:00:00',
                    'end_time'     => '23:59:59',
                ];

                if (Schema::hasColumn('user_availabilities', 'approval_status')) {
                    $defaults['approval_status'] = 'Approved';
                }

                UserAvailability::firstOrCreate(
                    [
                        'user_id'     => $user->id,
                        'day_of_week' => $day,
                    ],
                    $defaults
                );
            }
        }

        return redirect()->back()->with('success', "Account status for {$user->name} set to " . ucfirst($request->status) . ".");
    }

    /**
     * Update the specified user's assigned branch.
     */
    public function updateBranch(Request $request, User $user)
    {
        $request->validate([
            'branch' => 'required|in:JB Lapu Lapu,JB Centro,JB Briones',
        ]);

        $user->update([
            'branch' => $request->branch,
        ]);

        return redirect()->back()->with('success', "Assigned branch for {$user->name} updated to {$request->branch}.");
    }
}