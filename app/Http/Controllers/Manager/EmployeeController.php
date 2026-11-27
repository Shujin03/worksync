<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\User;
use App\Models\UserAvailability;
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
            ->paginate(10)
            ->withQueryString();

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

        $shifts = Shift::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        $availabilities = UserAvailability::where('user_id', $user->id)
            ->get()
            ->keyBy('day_of_week');

        return view('manager.employees.show', compact(
            'user',
            'activeBranch',
            'shifts',
            'availabilities'
        ));
    }
}