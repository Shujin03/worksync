<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of all registered staff.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));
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

        return redirect()->back()->with('success', "Role for {$user->name} updated to " . ucfirst($request->role));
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
}