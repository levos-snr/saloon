{{-- FILE PATH: resources/views/customer/home.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<x-ui.page-header
    eyebrow="Customer Portal"
    :title="'Welcome, ' . session('name')"
    subtitle="Plan upcoming visits, monitor purchases, and manage your account in one place."
/>

{{-- Stats Row --}}
<div class="dashboard-grid mb-8">
    <x-ui.stat-card label="Upcoming Appts" :value="$upcomingAppointments" tone="amber" :icon="'<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg>'" />
    <x-ui.stat-card label="Total Spent" :value="'KSh ' . number_format($totalPurchases)" tone="slate" :icon="'<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>'" />
    <x-ui.stat-card label="Account" value="Active" tone="emerald" :icon="'<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z\'/></svg>'" />
</div>

@if(isset($activeOffers) && $activeOffers->count())
<div class="glass-panel p-5 mb-8">
    <div class="flex items-center justify-between mb-3">
        <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Your Personalized Offers</h3>
        <a href="{{ route('customer.profile.view') }}" class="text-xs text-slate-600 hover:underline">View all</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        @foreach($activeOffers as $offer)
            <div class="rounded-xl border border-white/70 bg-white/70 p-4">
                <p class="text-xs text-slate-400 uppercase tracking-widest">{{ $offer->code }}</p>
                <p class="font-medium text-slate-800 mt-1">{{ $offer->title }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $offer->expires_at ? 'Expires '.$offer->expires_at->format('d M') : 'No expiry' }}</p>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Quick Links --}}
    <div class="lg:col-span-2">
        <x-ui.quick-links title="Quick Actions" :links="[
            ['route' => 'customer.appointments.create', 'label' => 'Book Appointment', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'icon_bg' => 'bg-amber-50 text-amber-700'],
            ['route' => 'customer.appointments.view', 'label' => 'My Appointments', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'icon_bg' => 'bg-slate-100 text-slate-700'],
            ['route' => 'customer.services.view', 'label' => 'Browse Services', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'icon_bg' => 'bg-amber-50 text-amber-700'],
            ['route' => 'customer.items.view', 'label' => 'Shop Products', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'icon_bg' => 'bg-slate-100 text-slate-700'],
            ['route' => 'customer.cart.view', 'label' => 'Shopping Cart', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z', 'icon_bg' => 'bg-amber-50 text-amber-700'],
            ['route' => 'customer.ar.index', 'label' => 'AR Consultation', 'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M4 6h8a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z', 'icon_bg' => 'bg-slate-100 text-slate-700'],
        ]" />
    </div>

    {{-- Profile Summary --}}
    <div class="space-y-4">
        <div class="glass-panel p-6">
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
                   class="primary-btn w-full text-center text-xs">
                    View Profile
                </a>
                <a href="{{ route('customer.profile.edit') }}"
                   class="secondary-btn w-full text-center text-xs">
                    Edit Profile
                </a>
            </div>
        </div>

        {{-- Tip Card --}}
        <div class="glass-panel-strong p-6">
            <p class="subtle-label mb-2">Pro Tip</p>
            <p class="font-['Cormorant_Garamond'] text-xl font-semibold leading-snug mb-3">
                Book appointments in advance for the best slots.
            </p>
            <a href="{{ route('customer.appointments.create') }}"
               class="primary-btn text-xs">
                Book Now →
            </a>
        </div>
    </div>

</div>
@endsection
