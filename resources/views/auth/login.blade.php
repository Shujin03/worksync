<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Log In</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a1128] font-sans antialiased text-white h-screen flex flex-col justify-center items-center m-0 overflow-hidden">

    <!-- Container -->
    <div class="w-full max-w-md p-8 flex flex-col items-center">
        <!-- Logo & Branding -->
        <div class="mb-8 text-center">
            <div class="inline-flex bg-blue-600 p-3 rounded-2xl text-white font-bold shadow-lg shadow-blue-600/30 mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h1 class="text-2xl font-bold tracking-wide text-white">WorkSync</h1>
            <p class="text-xs text-gray-400 mt-1">Employee Scheduling & Management Portal</p>
        </div>

        <!-- Login Card -->
        <div class="w-full bg-[#141f3d] border border-blue-900/50 rounded-2xl shadow-2xl p-8">
            <x-auth-session-status class="mb-4 text-xs text-emerald-400" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-400" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" required autocomplete="current-password"
                           class="w-full bg-[#0a1128] border border-blue-900/60 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-400" />
                </div>

                <div class="flex items-center justify-between text-xs text-gray-300">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-[#0a1128] border-blue-900 text-blue-600 focus:ring-blue-500">
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-blue-400 hover:underline">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm shadow-lg shadow-blue-600/30 transition">
                    Log In
                </button>

                <div class="text-center pt-2">
                    <a href="{{ route('register') }}" class="text-xs text-gray-400 hover:text-white transition">Don't have an account? <span class="text-blue-400 font-medium">Register</span></a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>