{{-- FILE PATH: resources/views/staff/appointment/view.blade.php --}}
@extends('layouts.app')
@section('title', 'My Appointments')
@section('content')

<div class="mb-8">
    <p class="subtle-label mb-1">Schedule</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">My Appointments</h1>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

@php
$statusMap = [
    1 => ['label' => 'Pending',   'class' => 'bg-amber-50 text-amber-700',   'next' => [2 => 'Confirm', 4 => 'Cancel']],
    2 => ['label' => 'Confirmed', 'class' => 'bg-blue-50 text-blue-700',     'next' => [3 => 'Complete', 4 => 'Cancel']],
    3 => ['label' => 'Completed', 'class' => 'bg-emerald-50 text-emerald-700','next' => []],
    4 => ['label' => 'Cancelled', 'class' => 'bg-red-50 text-red-500',       'next' => []],
    5 => ['label' => 'No Show',   'class' => 'bg-stone-100 text-stone-500',  'next' => []],
];
@endphp

<div class="glass-panel overflow-hidden">
    @if($appointments->isEmpty())
        <div class="px-8 py-20 text-center">
            <svg class="w-12 h-12 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-stone-400 text-sm">No appointments assigned to you yet.</p>
        </div>
    @else
        <div class="overflow-x-auto rounded-2xl">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50/60">
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Customer</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date & Time</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Service</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                        <th class="px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($appointments as $appt)
                    @php $s = $statusMap[$appt->Status] ?? ['label'=>'Unknown','class'=>'bg-stone-100 text-stone-400','next'=>[]]; @endphp
                    <tr class="hover:bg-amber-50/30 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-medium text-stone-800">
                                {{ $appt->customer->F_name ?? '—' }} {{ $appt->customer->L_name ?? '' }}
                            </p>
                            <p class="text-xs text-stone-400 mt-0.5">{{ $appt->customer->Mobile ?? '' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-stone-800">{{ \Carbon\Carbon::parse($appt->Date)->format('d M Y') }}</p>
                            <p class="text-xs text-stone-400 mt-0.5">{{ \Carbon\Carbon::parse($appt->Time)->format('h:i A') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-stone-700">{{ $appt->serviceSubcategory->ser_cat_name ?? '—' }}</p>
                            <p class="text-xs text-stone-400 mt-0.5">{{ $appt->serviceCategory->Cat_name ?? '—' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full {{ $s['class'] }}">
                                {{ $s['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if(!empty($s['next']))
                            <div class="flex items-center justify-end gap-2 flex-wrap">
                                @foreach($s['next'] as $statusCode => $label)
                                <form method="POST" action="{{ route('staff.appointments.status', $appt->App_id) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="{{ $statusCode }}">
                                    <button type="submit"
                                            class="text-xs px-3 py-1.5 rounded-lg border transition-colors
                                            {{ $statusCode == 4
                                                ? 'border-red-200 text-red-500 hover:bg-red-50'
                                                : 'border-stone-200 text-stone-600 hover:bg-amber-50 hover:border-amber-300 hover:text-amber-700' }}">
                                        {{ $label }}
                                    </button>
                                </form>
                                @endforeach
                            </div>
                            @else
                                @if((int)$appt->Status === 3)
                                    <details class="text-left inline-block">
                                        <summary class="cursor-pointer text-xs px-3 py-1.5 rounded-lg border border-emerald-200 text-emerald-700 hover:bg-emerald-50">Add Transformation</summary>
                                        <form method="POST" action="{{ route('staff.appointments.transformations.store', $appt->App_id) }}" enctype="multipart/form-data" class="mt-2 p-3 bg-white border border-stone-200 rounded-lg space-y-2 w-72">
                                            @csrf
                                            <input type="file" name="before_image" required class="text-xs w-full">
                                            <input type="file" name="after_image" required class="text-xs w-full">
                                            <select name="visibility" class="w-full text-xs border border-stone-200 rounded-lg px-2 py-1.5">
                                                <option value="customer_only">Customer only</option>
                                                <option value="showcase">Showcase</option>
                                                <option value="private">Private</option>
                                            </select>
                                            <textarea name="notes" rows="2" class="w-full text-xs border border-stone-200 rounded-lg px-2 py-1.5" placeholder="Optional notes"></textarea>
                                            <button class="w-full text-xs px-3 py-2 rounded-lg bg-stone-900 text-white">Save</button>
                                        </form>
                                    </details>
                                @else
                                    <span class="text-xs text-stone-300">—</span>
                                @endif
                            @endif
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
