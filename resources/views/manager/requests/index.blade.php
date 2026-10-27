@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Shift Requests & Approvals</h1>
            <p class="text-sm text-gray-500 mt-1">Review and manage employee shift changes, swap requests, and availability updates.</p>
        </div>
        <div class="bg-amber-50 text-amber-700 text-xs font-semibold px-4 py-2 rounded-xl border border-amber-200">
            Pending Action: 2 Requests
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Requests Table -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase bg-gray-50">
                    <th class="p-4">Employee</th>
                    <th class="p-4">Request Type</th>
                    <th class="p-4">Details</th>
                    <th class="p-4">Submitted</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @foreach ($requests as $req)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-semibold text-gray-900">{{ $req->employee_name }}</td>
                        <td class="p-4">
                            <span class="bg-blue-100 text-blue-700 text-xs px-2.5 py-1 rounded-full font-medium">{{ $req->type }}</span>
                        </td>
                        <td class="p-4 text-gray-600 text-xs">{{ $req->details }}</td>
                        <td class="p-4 text-gray-400 text-xs">{{ $req->created_at }}</td>
                        <td class="p-4 text-right space-x-2">
                            <form method="POST" action="{{ route('manager.requests.update', $req->id) }}" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition">
                                    Approve
                                </button>
                            </form>
                            <form method="POST" action="{{ route('manager.requests.update', $req->id) }}" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition">
                                    Reject
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection