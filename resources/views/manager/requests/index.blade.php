@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Shift Requests & Approvals</h1>
            <p class="text-sm text-gray-500 mt-1">Review and manage employee shift changes, swap requests, and availability updates.</p>
        </div>
        <div class="bg-amber-50 text-amber-700 text-xs font-semibold px-4 py-2 rounded-xl border border-amber-200">
            Pending Action: {{ $allRequests->where('status', 'Pending Review')->count() }} Requests
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Requests Table Container with Responsive Scroll & Zoom Fix -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase bg-gray-50">
                        <th class="p-4 whitespace-nowrap">Employee</th>
                        <th class="p-4 whitespace-nowrap">Request Type</th>
                        <th class="p-4 min-w-[250px]">Details</th>
                        <th class="p-4 whitespace-nowrap">Status</th>
                        <th class="p-4 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($allRequests as $req)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 font-semibold text-gray-900 whitespace-nowrap">{{ $req->user->name ?? 'Unknown' }}</td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="bg-blue-100 text-blue-700 text-xs px-2.5 py-1 rounded-full font-medium inline-block whitespace-nowrap">{{ $req->request_type }}</span>
                            </td>
                            <td class="p-4 text-gray-600 text-xs">
                                <p class="font-medium text-gray-900">{{ $req->reason }}</p>
                                <span class="text-gray-400">Target Date: {{ $req->target_date }}</span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium inline-block whitespace-nowrap
                                    {{ $req->status == 'Approved' ? 'bg-emerald-100 text-emerald-700' : ($req->status == 'Rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $req->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap">
                                @if($req->status == 'Pending Review')
                                    <div class="flex items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('manager.requests.update', $req->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Approved">
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition cursor-pointer">
                                                Approve
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('manager.requests.update', $req->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow transition cursor-pointer">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs font-medium text-gray-400 italic">Resolved</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-sm text-gray-500">Wala pay pending shift requests gikan sa mga empleyado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection