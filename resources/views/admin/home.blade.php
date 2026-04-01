{{-- FILE PATH: resources/views/admin/home.blade.php --}}
@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin Portal</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-900">Dashboard</h1>
    </div>
    <div class="hidden sm:flex items-center gap-2 text-xs text-stone-400">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        {{ now()->format('l, d F Y') }}
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Customers</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-amber-700 leading-none">{{ $totalCustomers }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Staff</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-purple-700 leading-none">{{ $totalStaff }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-sky-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Today's Appts</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-sky-700 leading-none">{{ $todayAppointments }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Revenue</p>
            <p class="font-['Cormorant_Garamond'] text-3xl font-semibold text-emerald-700 leading-none">₹{{ number_format($totalRevenue) }}</p>
        </div>
    </div>
</div>

{{-- Alert row --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    @if($pendingLeaves > 0)
    <a href="{{ route('admin.leaves.view', ['status' => 'pending']) }}"
       class="flex items-center gap-3 bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4 hover:bg-amber-100 transition-colors">
        <div class="w-8 h-8 rounded-lg bg-amber-200 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs font-medium text-amber-800">{{ $pendingLeaves }} pending leave{{ $pendingLeaves > 1 ? 's' : '' }}</p>
            <p class="text-xs text-amber-600">Requires action</p>
        </div>
    </a>
    @endif
    @if($pendingFeedback > 0)
    <a href="{{ route('admin.feedback.view', ['status' => 0]) }}"
       class="flex items-center gap-3 bg-sky-50 border border-sky-200 rounded-2xl px-5 py-4 hover:bg-sky-100 transition-colors">
        <div class="w-8 h-8 rounded-lg bg-sky-200 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-sky-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs font-medium text-sky-800">{{ $pendingFeedback }} feedback under review</p>
            <p class="text-xs text-sky-600">Awaiting publish</p>
        </div>
    </a>
    @endif
    @if($lowStockItems > 0)
    <a href="{{ route('admin.items.view') }}"
       class="flex items-center gap-3 bg-red-50 border border-red-200 rounded-2xl px-5 py-4 hover:bg-red-100 transition-colors">
        <div class="w-8 h-8 rounded-lg bg-red-200 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-red-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
            </svg>
        </div>
        <div>
            <p class="text-xs font-medium text-red-800">{{ $lowStockItems }} item{{ $lowStockItems > 1 ? 's' : '' }} low stock</p>
            <p class="text-xs text-red-500">Needs restocking</p>
        </div>
    </a>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Quick Navigation --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Quick Navigation</h3>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-px bg-stone-100">
            @foreach([
                ['route' => 'admin.customers.view',      'label' => 'Customers',          'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'text-amber-600 bg-amber-50'],
                ['route' => 'admin.staff.view',          'label' => 'Staff',              'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',                         'color' => 'text-purple-600 bg-purple-50'],
                ['route' => 'admin.appointments.view',   'label' => 'Appointments',       'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',    'color' => 'text-sky-600 bg-sky-50'],
                ['route' => 'admin.leaves.view',         'label' => 'Leaves',             'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'color' => 'text-amber-600 bg-amber-50'],
                ['route' => 'admin.services.view',       'label' => 'Services',           'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'color' => 'text-rose-600 bg-rose-50'],
                ['route' => 'admin.items.view',          'label' => 'Inventory',          'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10',                                         'color' => 'text-teal-600 bg-teal-50'],
                ['route' => 'admin.brands.view',         'label' => 'Brands',             'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z', 'color' => 'text-indigo-600 bg-indigo-50'],
                ['route' => 'admin.feedback.view',       'label' => 'Feedback',           'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'color' => 'text-emerald-600 bg-emerald-50'],
                ['route' => 'admin.bills.view',          'label' => 'Bills',              'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'text-stone-600 bg-stone-100'],
            ] as $link)
            <a href="{{ route($link['route']) }}"
               class="flex flex-col items-center justify-center gap-2 bg-white hover:bg-stone-50 transition-colors py-6 px-3 group">
                <div class="w-10 h-10 rounded-xl {{ $link['color'] }} flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $link['icon'] }}"/>
                    </svg>
                </div>
                <span class="text-xs text-stone-600 font-medium group-hover:text-stone-900">{{ $link['label'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="space-y-4">

        {{-- Recent Appointments --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                <h3 class="font-['Cormorant_Garamond'] text-xl font-semibold">Recent Appointments</h3>
                <a href="{{ route('admin.appointments.view') }}" class="text-xs text-amber-600 hover:text-amber-800">View all</a>
            </div>
            <div class="divide-y divide-stone-50">
                @forelse($recentAppointments as $appt)
                @php
                    $sc = [1=>'bg-amber-50 text-amber-700',2=>'bg-sky-50 text-sky-700',3=>'bg-emerald-50 text-emerald-700',4=>'bg-red-50 text-red-500',5=>'bg-stone-100 text-stone-500'];
                    $sl = [1=>'Pending',2=>'Confirmed',3=>'Completed',4=>'Cancelled',5=>'No Show'];
                @endphp
                <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-stone-800 truncate">
                            {{ $appt->customer->F_name ?? '—' }} {{ $appt->customer->L_name ?? '' }}
                        </p>
                        <p class="text-xs text-stone-400 mt-0.5">
                            {{ \Carbon\Carbon::parse($appt->Date)->format('d M') }} · {{ $appt->serviceSubcategory->ser_cat_name ?? '—' }}
                        </p>
                    </div>
                    <span class="flex-shrink-0 text-xs font-medium px-2 py-0.5 rounded-full {{ $sc[$appt->Status] ?? 'bg-stone-100 text-stone-400' }}">
                        {{ $sl[$appt->Status] ?? '?' }}
                    </span>
                </div>
                @empty
                <div class="px-5 py-6 text-center text-stone-400 text-xs">No appointments yet</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Feedback --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                <h3 class="font-['Cormorant_Garamond'] text-xl font-semibold">Recent Feedback</h3>
                <a href="{{ route('admin.feedback.view') }}" class="text-xs text-amber-600 hover:text-amber-800">View all</a>
            </div>
            <div class="divide-y divide-stone-50">
                @forelse($recentFeedback as $fb)
                <div class="px-5 py-3.5">
                    <div class="flex items-center justify-between mb-1">
                        <p class="text-xs font-medium text-stone-700">{{ $fb->user->F_name ?? '—' }} {{ $fb->user->L_name ?? '' }}</p>
                        @if($fb->status == 0)
                            <span class="text-xs bg-amber-50 text-amber-600 px-2 py-0.5 rounded-full">Under Review</span>
                        @else
                            <span class="text-xs bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full">Published</span>
                        @endif
                    </div>
                    <p class="text-xs text-stone-500 truncate">{{ $fb->Feed_msg }}</p>
                </div>
                @empty
                <div class="px-5 py-6 text-center text-stone-400 text-xs">No feedback yet</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
