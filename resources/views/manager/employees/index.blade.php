@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Employees List</h1>
            <p class="text-sm text-gray-500 mt-1">Manage and view all registered workforce accounts, roles, and details.</p>
        </div>
        
        <!-- Search Form -->
        <form method="GET" action="{{ route('manager.employees.index') }}" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search employee..." 
                class="bg-white border border-gray-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-64 shadow-sm">
            <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition shadow-sm">
                Search
            </button>
        </form>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Employees Table Container -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase bg-gray-50">
                        <th class="p-4 whitespace-nowrap">Employee Name</th>
                        <th class="p-4 whitespace-nowrap">Email Address</th>
                        <th class="p-4 whitespace-nowrap">System Role</th>
                        <th class="p-4 whitespace-nowrap">Status</th>
                        <th class="p-4 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($employees as $emp)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 font-semibold text-gray-900 whitespace-nowrap flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr($emp->name, 0, 2)) }}
                                </div>
                                {{ $emp->name }}
                            </td>
                            <td class="p-4 text-gray-600 whitespace-nowrap">{{ $emp->email }}</td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="bg-purple-100 text-purple-700 text-xs px-2.5 py-1 rounded-full font-medium inline-block whitespace-nowrap">
                                    {{ ucfirst($emp->role) }}
                                </span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="bg-emerald-100 text-emerald-700 text-xs px-2.5 py-1 rounded-full font-medium inline-block whitespace-nowrap">
                                    Active
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap">
                                <a href="{{ route('manager.employees.show', $emp->id) }}" class="text-blue-600 hover:text-blue-800 text-xs font-semibold px-3 py-1.5 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-sm text-gray-500">Walay nakit-an nga empleyado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Links -->
        @if ($employees->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                {{ $employees->appends(['search' => $search])->links() }}
            </div>
        @endif
    </div>
</div>
@endsection