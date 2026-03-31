{{-- FILE PATH: resources/views/customer/home.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Header --}}
<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Welcome back</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-900">
        {{ session('name') }}
    </h1>
    <p class="text-stone-400 text-sm mt-1">Here's what's happening with your account today.</p>
</div>

{{-- Stats Row --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

    {{-- Upcoming Appointments --}}
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Upcoming Appts</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-amber-700">{{ $upcomingAppointments }}</p>
        </div>
    </div>

    {{-- Total Spent --}}
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-stone-100 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Total Spent</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-800">₹{{ number_format($totalPurchases) }}</p>
        </div>
    </div>

    {{-- Account Status --}}
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Account</p>
            <span class="inline-flex items-center gap-1.5 text-emerald-700 text-sm font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>Active
            </span>
        </div>
    </div>

</div>

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Quick Links --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Quick Actions</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 divide-x-0 sm:divide-x divide-y divide-stone-50">
            @foreach ([
                ['route' => 'customer.appointments.create', 'label' => 'Book Appointment',  'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'accent' => 'amber'],
                ['route' => 'customer.appointments.view',  'label' => 'My Appointments',    'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'accent' => 'stone'],
                ['route' => 'customer.services.view',      'label' => 'Browse Services',    'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'accent' => 'amber'],
                ['route' => 'customer.items.view',         'label' => 'Shop Products',      'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'accent' => 'stone'],
                ['route' => 'customer.cart.view',          'label' => 'Shopping Cart',      'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z', 'accent' => 'amber'],
                ['route' => 'customer.purchases.view',     'label' => 'Purchase History',   'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'accent' => 'stone'],
                ['route' => 'customer.bills.view',         'label' => 'My Bills',           'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'accent' => 'amber'],
                ['route' => 'customer.feedback.view',      'label' => 'My Feedback',        'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'accent' => 'stone'],
            ] as $link)
            <a href="{{ route($link['route']) }}"
               class="flex items-center gap-4 px-6 py-4 hover:bg-amber-50/50 transition-colors group border-b border-stone-50">
                <div class="w-8 h-8 rounded-lg {{ $link['accent'] === 'amber' ? 'bg-amber-50 text-amber-600' : 'bg-stone-100 text-stone-500' }} flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $link['icon'] }}"/>
                    </svg>
                </div>
                <span class="text-sm text-stone-700 group-hover:text-amber-800 flex-1">{{ $link['label'] }}</span>
                <svg class="w-4 h-4 text-stone-200 group-hover:text-amber-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Profile Summary --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6">
            <div class="flex flex-col items-center text-center mb-5">
                <div class="w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center mb-3 ring-4 ring-amber-50">
                    <span class="font-['Cormorant_Garamond'] text-2xl font-semibold text-amber-700">
                        {{ strtoupper(substr(session('name'), 0, 1)) }}
                    </span>
                </div>
                <p class="font-medium text-stone-800 text-sm">{{ session('name') }}</p>
                <p class="text-xs text-stone-400 mt-0.5">Customer</p>
            </div>
            <div class="space-y-2">
                <a href="{{ route('customer.profile.view') }}"
                   class="block w-full text-center text-xs font-medium bg-stone-900 hover:bg-stone-700 text-white py-2.5 rounded-xl transition-colors">
                    View Profile
                </a>
                <a href="{{ route('customer.profile.edit') }}"
                   class="block w-full text-center text-xs font-medium border border-stone-200 hover:border-amber-300 text-stone-600 hover:text-amber-700 py-2.5 rounded-xl transition-colors">
                    Edit Profile
                </a>
            </div>
        </div>

        {{-- Tip Card --}}
        <div class="bg-stone-900 rounded-2xl p-6 text-white">
            <p class="text-xs uppercase tracking-widest text-amber-400 mb-2">Pro Tip</p>
            <p class="font-['Cormorant_Garamond'] text-xl font-semibold leading-snug mb-3">
                Book appointments in advance for the best slots.
            </p>
            <a href="{{ route('customer.appointments.create') }}"
               class="inline-block text-xs bg-amber-500 hover:bg-amber-400 text-white font-medium px-4 py-2 rounded-lg transition-colors">
                Book Now →
            </a>
        </div>
    </div>

</div>
@endsection
