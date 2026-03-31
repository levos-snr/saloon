@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Dashboard</h1>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    <div class="bg-white rounded-xl p-6 border border-stone-100 shadow-sm">
        <p class="text-xs text-stone-400 uppercase tracking-widest mb-2">Customers</p>
        <p class="font-['Cormorant_Garamond'] text-5xl font-semibold text-stone-800">{{ $totalCustomers }}</p>
    </div>
    <div class="bg-white rounded-xl p-6 border border-stone-100 shadow-sm">
        <p class="text-xs text-stone-400 uppercase tracking-widest mb-2">Staff</p>
        <p class="font-['Cormorant_Garamond'] text-5xl font-semibold text-emerald-700">{{ $totalStaff }}</p>
    </div>
    <div class="bg-white rounded-xl p-6 border border-stone-100 shadow-sm">
        <p class="text-xs text-stone-400 uppercase tracking-widest mb-2">Appointments</p>
        <p class="font-['Cormorant_Garamond'] text-5xl font-semibold text-amber-700">{{ $totalAppointments }}</p>
    </div>
    <div class="bg-white rounded-xl p-6 border border-stone-100 shadow-sm">
        <p class="text-xs text-stone-400 uppercase tracking-widest mb-2">Revenue</p>
        <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-800">₹{{ number_format($totalBills) }}</p>
    </div>
</div>

{{-- Quick links --}}
<div class="bg-white rounded-xl border border-stone-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-stone-100">
        <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Quick Links</h3>
    </div>
    <div class="divide-y divide-stone-50">
        @foreach ([
            ['route' => 'admin.customers.view', 'label' => 'Manage Customers'],
            ['route' => 'admin.staff.view', 'label' => 'Manage Staff'],
            ['route' => 'admin.appointments.view', 'label' => 'View Appointments'],
            ['route' => 'admin.services.view', 'label' => 'Manage Services'],
            ['route' => 'admin.items.view', 'label' => 'Manage Items'],
            ['route' => 'admin.leaves.view', 'label' => 'Manage Leaves'],
            ['route' => 'admin.feedback.view', 'label' => 'View Feedback'],
            ['route' => 'admin.bills.view', 'label' => 'View Bills'],
        ] as $link)
        <a href="{{ route($link['route']) }}" class="flex items-center justify-between px-6 py-4 hover:bg-amber-50 transition-colors group">
            <span class="text-sm text-stone-700 group-hover:text-amber-800">{{ $link['label'] }}</span>
            <svg class="w-4 h-4 text-stone-300 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
        @endforeach
    </div>
</div>
@endsection
