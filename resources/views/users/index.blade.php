@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
            <p class="text-sm text-gray-500 mt-1">Review registered accounts, approve pending users, elevate roles, and manage store staff permissions.</p>
        </div>
        <div class="bg-blue-50 text-blue-700 text-xs font-semibold px-4 py-2 rounded-xl border border-blue-100">
            Total Staff: {{ $users->count() }}
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase bg-gray-50">
                        <th class="p-4">Staff Member</th>
                        <th class="p-4">Current Role</th>
                        <th class="p-4">Approval Status</th>
                        <th class="p-4">Position</th>
                        <th class="p-4">Branch</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @foreach ($users as $user)
                        @php
                            $status = $user->status ?? 'approved';
                            $statusBadge = match ($status) {
                                'approved' => 'bg-emerald-100 text-emerald-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-sm">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                @if ($user->role === 'admin')
                                    <span class="bg-purple-100 text-purple-700 text-xs px-2.5 py-1 rounded-full font-semibold">Admin</span>
                                @elseif ($user->role === 'manager')
                                    <span class="bg-blue-100 text-blue-700 text-xs px-2.5 py-1 rounded-full font-semibold">Manager</span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 text-xs px-2.5 py-1 rounded-full font-semibold">Employee</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="{{ $statusBadge }} text-xs px-2.5 py-1 rounded-full font-semibold capitalize">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="p-4 font-medium text-gray-600">{{ $user->position ?? 'Dining Staff' }}</td>
                            <td class="p-4 text-gray-500">{{ $user->branch ?? 'North Branch' }}</td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if ($status !== 'approved')
                                        <form method="POST" action="{{ route('users.updateStatus', $user->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button
                                                type="submit"
                                                style="background-color: #059669; color: #ffffff;"
                                                class="text-xs font-semibold px-3 py-1.5 rounded-lg transition cursor-pointer"
                                            >
                                                Approve
                                            </button>
                                        </form>
                                    @endif

                                    @if ($status !== 'rejected')
                                        <form method="POST" action="{{ route('users.updateStatus', $user->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button
                                                type="submit"
                                                style="background-color: #dc2626; color: #ffffff;"
                                                class="text-xs font-semibold px-3 py-1.5 rounded-lg transition cursor-pointer"
                                            >
                                                Reject
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('users.updateRole', $user->id) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="bg-gray-50 border border-gray-300 rounded-lg text-xs py-1.5 px-2.5 text-gray-700 focus:outline-none focus:border-blue-500 cursor-pointer">
                                            <option value="employee" {{ $user->role === 'employee' ? 'selected' : '' }}>Employee</option>
                                            <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>Manager</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection