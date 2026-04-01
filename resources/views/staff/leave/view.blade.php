{{-- FILE PATH: resources/views/staff/leave/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Leave Requests')
@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Leaves</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">My Leave Requests</h1>
    </div>
    <a href="{{ route('staff.leave.apply') }}"
       class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-700 text-white text-xs font-medium px-5 py-2.5 rounded-lg transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Apply for Leave
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

@php
$statusStyles = [
    'pending'  => 'bg-amber-50 text-amber-700',
    'approved' => 'bg-emerald-50 text-emerald-700',
    'rejected' => 'bg-red-50 text-red-500',
];
@endphp

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    @if($leaves->isEmpty())
        <div class="px-8 py-20 text-center">
            <svg class="w-12 h-12 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-stone-400 text-sm mb-5">You haven't submitted any leave requests yet.</p>
            <a href="{{ route('staff.leave.apply') }}"
               class="inline-block bg-stone-900 text-white text-xs px-5 py-2.5 rounded-lg hover:bg-stone-700 transition-colors">
                Apply for Leave
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50/60">
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">#</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Reason</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                        <th class="px-6 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($leaves as $leave)
                    <tr class="hover:bg-amber-50/30 transition-colors">
                        <td class="px-6 py-4 text-stone-400 text-xs">{{ $leave->Leave_id }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-stone-800">{{ \Carbon\Carbon::parse($leave->Date)->format('d M Y') }}</p>
                        </td>
                        <td class="px-6 py-4 text-stone-600 max-w-xs">
                            <p class="truncate">{{ $leave->Reason }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @php $style = $statusStyles[strtolower($leave->Status)] ?? 'bg-stone-100 text-stone-500'; @endphp
                            <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full {{ $style }}">
                                {{ ucfirst($leave->Status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if(strtolower($leave->Status) === 'pending')
                            <form method="POST" action="{{ route('staff.leave.delete', $leave->Leave_id) }}"
                                  onsubmit="return confirm('Delete this leave request?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-400 hover:text-red-600 transition-colors">Delete</button>
                            </form>
                            @endif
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
