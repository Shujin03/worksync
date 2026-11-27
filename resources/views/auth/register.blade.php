<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a1128] font-sans antialiased text-white min-h-screen flex flex-col justify-center items-center p-6 m-0">

    <div class="w-full max-w-md p-6 flex flex-col items-center">
        <!-- Logo & Header -->
        <div class="mb-6 text-center">
            <div class="inline-flex bg-blue-600 p-3 rounded-2xl text-white font-bold shadow-lg shadow-blue-600/30 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h1 class="text-2xl font-bold tracking-wide text-white">Create an Account</h1>
            <p class="text-xs text-gray-400 mt-1">Join WorkSync Employee Portal</p>
        </div>

        <!-- Registration Form Card -->
        <div class="w-full bg-[#141f3d] border border-blue-900/50 rounded-2xl shadow-2xl p-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-red-400" />
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-400" />
                </div>

                <!-- Role Selection Dropdown -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">Select Role</label>
                    <select name="role" required class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition cursor-pointer">
                        <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>Employee / Staff</option>
                        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-1 text-xs text-red-400" />
                </div>

                <!-- Branch Selection Dropdown -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">Assigned Branch</label>
                    <select name="branch" required class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition cursor-pointer">
                        <option value="JB Lapu Lapu" {{ old('branch', 'JB Lapu Lapu') == 'JB Lapu Lapu' ? 'selected' : '' }}>JB Lapu Lapu</option>
                        <option value="JB Centro" {{ old('branch') == 'JB Centro' ? 'selected' : '' }}>JB Centro</option>
                        <option value="JB Briones" {{ old('branch') == 'JB Briones' ? 'selected' : '' }}>JB Briones</option>
                    </select>
                    <x-input-error :messages="$errors->get('branch')" class="mt-1 text-xs text-red-400" />
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">Password</label>
                    <input type="password" name="password" required autocomplete="new-password"
                           class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-400" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                           class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-red-400" />
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm shadow-lg shadow-blue-600/30 transition mt-2">
                    Register Account
                </button>

                <div class="text-center pt-2">
                    <a href="{{ route('login') }}" class="text-xs text-gray-400 hover:text-white transition">Already registered? <span class="text-blue-400 font-medium">Log in</span></a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>