{{-- FILE PATH: resources/views/admin/leave/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Leave Requests')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Leave Requests</h1>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

{{-- Filter --}}
<form method="GET" class="flex gap-3 mb-6">
    <select name="status" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All Statuses</option>
        <option value="pending"  {{ request('status')=='pending'?'selected':'' }}>Pending</option>
        <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
        <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
    </select>
    <button type="submit" class="bg-stone-900 text-white text-xs font-medium px-5 py-2 rounded-xl hover:bg-stone-700 transition-colors">Filter</button>
    @if(request('status'))
    <a href="{{ route('admin.leaves.view') }}" class="text-sm text-stone-500 hover:text-stone-700 px-3 py-2">Clear</a>
    @endif
</form>

@php
$styles = [
    'pending'  => 'bg-amber-50 text-amber-700',
    'approved' => 'bg-emerald-50 text-emerald-700',
    'rejected' => 'bg-red-50 text-red-500',
];
@endphp

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    @if($leaves->isEmpty())
        <div class="px-8 py-20 text-center"><p class="text-stone-400 text-sm">No leave requests found.</p></div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Staff Member</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Reason</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @foreach($leaves as $leave)
                @php $style = $styles[strtolower($leave->Status)] ?? 'bg-stone-100 text-stone-500'; @endphp
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-stone-800">{{ $leave->user->F_name ?? '—' }} {{ $leave->user->L_name ?? '' }}</p>
                        <p class="text-xs text-stone-400 mt-0.5">{{ $leave->user->Email ?? '' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-stone-800">{{ \Carbon\Carbon::parse($leave->Date)->format('d M Y') }}</p>
                    </td>
                    <td class="px-6 py-4 text-stone-600 max-w-xs">
                        <p class="truncate">{{ $leave->Reason }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full {{ $style }}">
                            {{ ucfirst($leave->Status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            @if(strtolower($leave->Status) === 'pending')
                            <form method="POST" action="{{ route('admin.leaves.approve', $leave->Leave_id) }}" class="inline">
                                @csrf
                                <button class="text-xs text-emerald-600 hover:text-emerald-800 px-2 py-1 rounded border border-emerald-200 hover:bg-emerald-50 transition-colors">
                                    Approve
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.leaves.reject', $leave->Leave_id) }}" class="inline">
                                @csrf
                                <button class="text-xs text-red-500 hover:text-red-700 px-2 py-1 rounded border border-red-200 hover:bg-red-50 transition-colors">
                                    Reject
                                </button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('admin.leaves.delete', $leave->Leave_id) }}"
                                  onsubmit="return confirm('Delete this leave request?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-stone-300 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($leaves->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">{{ $leaves->links() }}</div>
    @endif
    @endif
</div>
@endsection
