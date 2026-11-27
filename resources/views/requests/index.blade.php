@extends('layouts.worksync')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="{ openModal: false }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Shift Requests</h1>
            <p class="text-sm text-gray-500 mt-1">Track your pending shift changes, swaps, and time-off requests.</p>
        </div>
        <button @click="openModal = true" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-lg shadow-blue-600/30 transition cursor-pointer">
            + New Request
        </button>
    </div>

    <!-- Listahan gikan sa Database -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="divide-y divide-gray-100">
            @forelse($requests as $req)
                <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-sm text-gray-900">{{ $req->request_type }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $req->status == 'Approved' ? 'bg-emerald-100 text-emerald-700' : ($req->status == 'Rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $req->status }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ $req->reason }} (Target Date: {{ $req->target_date }})</p>
                    </div>
                    <span class="text-xs text-gray-400">{{ $req->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-gray-500">You haven't submitted any shift requests yet.</div>
            @endforelse
        </div>
    </div>

    <!-- MODAL FORM -->
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4" style="display: none;">
        <div @click.away="openModal = false" class="bg-white border border-slate-100 rounded-3xl shadow-2xl w-full max-w-lg p-6 space-y-6 relative">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-base font-extrabold text-slate-900">Submit New Shift Request</h3>
                <button @click="openModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold transition cursor-pointer">✕</button>
            </div>

            <!-- Tinuod nga Form padulong sa Database -->
            <form action="{{ route('requests.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Request Type</label>
                    <select name="request_type" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800">
                        <option value="Shift Swap Request">Shift Swap Request</option>
                        <option value="Availability Change">Availability Change</option>
                        <option value="Time-Off / Leave">Time-Off / Leave</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Target Date</label>
                    <input type="date" name="target_date" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Reason / Details</label>
                    <textarea name="reason" rows="3" placeholder="Isulat ang rason..." class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800" required></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md cursor-pointer">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection