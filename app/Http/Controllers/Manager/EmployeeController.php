<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\BranchContext;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $activeBranch = BranchContext::activeBranch();
        $search = $request->input('search');

        $employees = BranchContext::scopeUsers(
            User::where('role', 'employee'),
            $activeBranch
        )
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('manager.employees.index', compact('employees', 'activeBranch', 'search'));
    }

    public function show(User $user)
    {
        $activeBranch = BranchContext::activeBranch();

        $isInBranch = BranchContext::scopeUsers(
            User::where('id', $user->id),
            $activeBranch
        )->exists();

        abort_unless($isInBranch, 404);

        return view('manager.employees.show', compact('user', 'activeBranch'));
    }
}