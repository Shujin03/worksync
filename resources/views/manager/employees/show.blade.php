@extends('layouts.worksync')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Button & Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('manager.employees.index') }}" class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center gap-1 mb-2">
                &larr; Back to Employees List
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Employee Profile</h1>
            <p class="text-sm text-gray-500 mt-0.5">Detailed view of workforce member credentials and schedule history.</p>
        </div>
        <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-3 py-1 rounded-full">
            {{ ucfirst($user->role) }}
        </span>
    </div>

    <!-- Profile Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xl">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                <p class="text-xs text-gray-400 mt-1">Member since: {{ $user->created_at->format('F d, Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gray-100 text-sm">
            <div class="bg-gray-50 p-4 rounded-xl">
                <span class="text-xs font-semibold text-gray-400 uppercase">Account Status</span>
                <p class="font-semibold text-emerald-600 mt-1">Active Account</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl">
                <span class="text-xs font-semibold text-gray-400 uppercase">Assigned Station / Role</span>
                <p class="font-semibold text-gray-800 mt-1">{{ ucfirst($user->role) }} Portal Access</p>
            </div>
        </div>
    </div>

    <!-- Recent Shifts Assigned -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden p-6 space-y-4">
        <h3 class="text-lg font-bold text-gray-900">Recent Assigned Shifts</h3>
        
        <div class="divide-y divide-gray-100">
            @forelse($shifts as $shift)
                <div class="py-3 flex items-center justify-between text-sm">
                    <div>
                        <span class="font-semibold text-gray-900">{{ $shift->date }}</span>
                        <p class="text-xs text-gray-500">{{ $shift->start_time }} - {{ $shift->end_time }} ({{ $shift->shift_type }})</p>
                    </div>
                    <span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-lg font-medium">
                        {{ $shift->branch ?? 'North Branch' }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-500 py-4 text-center">Wala pay nailhan nga mga shift nga gi-assign sa kini nga empleyado.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection