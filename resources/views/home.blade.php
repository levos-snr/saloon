@extends('layouts.app')

@section('title', 'Home - Salon Management')

@section('content')
<section class="glass-panel-strong relative overflow-hidden px-6 py-12 sm:px-10 sm:py-14 lg:px-14 lg:py-16">
    <div class="absolute -right-24 top-4 h-60 w-60 rounded-full bg-violet-300/20 blur-3xl"></div>
    <div class="absolute -left-24 bottom-0 h-56 w-56 rounded-full bg-cyan-300/20 blur-3xl"></div>
    <div class="relative grid gap-8 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="subtle-label mb-3">Luxury salon operating platform</p>
            <h1 class="font-['Cormorant_Garamond'] text-5xl font-semibold leading-tight text-slate-900 sm:text-6xl lg:text-7xl">
                Calm design.
                <span class="block italic text-slate-700">Powerful operations.</span>
            </h1>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                Deliver high-touch beauty experiences with modern booking, staff coordination, retail tracking, and customer engagement in one premium workspace.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @if (session('user_id'))
                    <a href="{{ route('dashboard') }}" class="primary-btn">Go to Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="primary-btn">Create Account</a>
                    <a href="{{ route('login') }}" class="secondary-btn">Sign In</a>
                @endif
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['label' => 'Client Satisfaction', 'value' => '98%'],
                ['label' => 'Avg Booking Time', 'value' => '32 sec'],
                ['label' => 'Service Programs', 'value' => '150+'],
                ['label' => 'Product Portfolio', 'value' => '400+'],
            ] as $kpi)
                <div class="glass-panel px-5 py-4">
                    <p class="subtle-label mb-2">{{ $kpi['label'] }}</p>
                    <p class="font-['Cormorant_Garamond'] text-3xl font-semibold text-slate-900">{{ $kpi['value'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="mt-10 grid gap-5 md:grid-cols-3">
    @foreach ([
        ['title' => 'Premium Services', 'desc' => 'Curated service menus with staff-ready workflows for hair, spa, skin, and nails.'],
        ['title' => 'Smart Commerce', 'desc' => 'Retail and service sales in one flow with full billing visibility and clean checkout journeys.'],
        ['title' => 'Role Dashboards', 'desc' => 'Actionable dashboards for admins, staff, and customers with role-specific priorities.'],
    ] as $feature)
        <article class="glass-panel p-6">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-slate-900">{{ $feature['title'] }}</h3>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $feature['desc'] }}</p>
        </article>
    @endforeach
</section>
@endsection
