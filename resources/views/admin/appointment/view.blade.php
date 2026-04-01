{{-- FILE PATH: resources/views/admin/appointment/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Appointments')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Appointments</h1>
    </div>
    <span class="text-xs text-stone-400 bg-stone-100 px-3 py-1.5 rounded-lg">{{ $appointments->total() }} total</span>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

{{-- Filters --}}
<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="date" name="date" value="{{ request('date') }}"
           class="border border-stone-200 rounded-xl px-4 py-2 text-sm focus:border-amber-400 outline-none">
    <select name="status" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All Statuses</option>
        <option value="1" {{ request('status')==1?'selected':'' }}>Pending</option>
        <option value="2" {{ request('status')==2?'selected':'' }}>Confirmed</option>
        <option value="3" {{ request('status')==3?'selected':'' }}>Completed</option>
        <option value="4" {{ request('status')==4?'selected':'' }}>Cancelled</option>
        <option value="5" {{ request('status')==5?'selected':'' }}>No Show</option>
    </select>
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer…"
           class="border border-stone-200 rounded-xl px-4 py-2 text-sm focus:border-amber-400 outline-none">
    <button type="submit"
            class="bg-stone-900 text-white text-xs font-medium px-5 py-2 rounded-xl hover:bg-stone-700 transition-colors">
        Filter
    </button>
    @if(request()->hasAny(['date','status','search']))
    <a href="{{ route('admin.appointments.view') }}"
       class="text-sm text-stone-500 hover:text-stone-700 px-3 py-2 transition-colors">Clear</a>
    @endif
</form>

@php
$statusMap = [
    1 => ['label'=>'Pending',   'class'=>'bg-amber-50 text-amber-700'],
    2 => ['label'=>'Confirmed', 'class'=>'bg-sky-50 text-sky-700'],
    3 => ['label'=>'Completed', 'class'=>'bg-emerald-50 text-emerald-700'],
    4 => ['label'=>'Cancelled', 'class'=>'bg-red-50 text-red-500'],
    5 => ['label'=>'No Show',   'class'=>'bg-stone-100 text-stone-500'],
];
@endphp

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    @if($appointments->isEmpty())
        <div class="px-8 py-20 text-center"><p class="text-stone-400 text-sm">No appointments found.</p></div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Customer</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date & Time</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Service</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Staff</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @foreach($appointments as $appt)
                @php $s = $statusMap[$appt->Status] ?? ['label'=>'?','class'=>'bg-stone-100 text-stone-400']; @endphp
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-stone-800">{{ $appt->customer->F_name ?? '—' }} {{ $appt->customer->L_name ?? '' }}</p>
                        <p class="text-xs text-stone-400">{{ $appt->customer->Mobile ?? '' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-stone-800">{{ \Carbon\Carbon::parse($appt->Date)->format('d M Y') }}</p>
                        <p class="text-xs text-stone-400 mt-0.5">{{ \Carbon\Carbon::parse($appt->Time)->format('h:i A') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-stone-700">{{ $appt->serviceSubcategory->ser_cat_name ?? '—' }}</p>
                        <p class="text-xs text-stone-400 mt-0.5">{{ $appt->serviceCategory->Cat_name ?? '—' }}</p>
                    </td>
                    <td class="px-6 py-4 text-stone-600 text-sm">
                        {{ $appt->staff->F_name ?? '—' }} {{ $appt->staff->L_name ?? '' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full {{ $s['class'] }}">{{ $s['label'] }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <form method="POST" action="{{ route('admin.appointments.status', $appt->App_id) }}">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs border border-stone-200 rounded-lg px-2 py-1 bg-white text-stone-600 focus:border-amber-400 outline-none">
                                    @foreach([1=>'Pending',2=>'Confirmed',3=>'Completed',4=>'Cancelled',5=>'No Show'] as $v=>$l)
                                    <option value="{{ $v }}" {{ $appt->Status==$v?'selected':'' }}>{{ $l }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <form method="POST" action="{{ route('admin.appointments.delete', $appt->App_id) }}"
                                  onsubmit="return confirm('Delete this appointment?')" class="inline">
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
    @if($appointments->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">{{ $appointments->links() }}</div>
    @endif
    @endif
</div>
@endsection
