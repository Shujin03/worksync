<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'role' => ['required', 'string', 'in:admin,manager,employee'],
            'branch' => ['required', 'string', 'in:JB Lapu Lapu,JB Centro,JB Briones'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Automatically assign position/department title based on chosen role
        $position = match ($request->role) {
            'admin' => 'Store Administrator',
            'manager' => 'Branch Manager',
            default => 'Dining Staff',
        };

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => 'pending',
            'position' => $position,
            'department' => 'Operations',
            'branch' => $request->branch,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        return redirect()->route('login')
            ->with('status', 'Account created! Please wait for Admin approval before logging in.');
    }
}