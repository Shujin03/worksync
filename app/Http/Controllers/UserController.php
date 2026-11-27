<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\BranchContext;
use Illuminate\Http\Request;

class UserController extends Controller
{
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
     * Update the specified user's approval status.
     */
    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending',
        ]);

        $user->update([
            'status' => $request->status,
        ]);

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