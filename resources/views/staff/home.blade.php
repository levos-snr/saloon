@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Staff Portal</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-900">
            Welcome, {{ session('name') }}
        </h1>
    </div>
    <div class="hidden sm:flex items-center gap-2 text-xs text-stone-400">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        {{ now()->format('l, d F Y') }}
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Today's Appointments</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-amber-700 leading-none">{{ $todayAppointments }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Total Appointments</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-emerald-700 leading-none">{{ $totalAppointments }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-stone-100 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest mb-1">Pending Leaves</p>
            <p class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-800 leading-none">{{ $pendingLeaves }}</p>
        </div>
    </div>

</div>

{{-- Main grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Quick Links --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Quick Navigation</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-stone-50">
            @foreach ([
                [
                    'route' => 'staff.appointments.view',
                    'label' => 'My Appointments',
                    'desc'  => 'View your schedule',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
                    'color' => 'text-amber-600 bg-amber-50',
                ],
                [
                    'route' => 'staff.services.view',
                    'label' => 'My Services',
                    'desc'  => 'Services catalogue',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
                    'color' => 'text-purple-600 bg-purple-50',
                ],
                [
                    'route' => 'staff.leaves.view',
                    'label' => 'Leave Requests',
                    'desc'  => 'View & apply for leave',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
                    'color' => 'text-sky-600 bg-sky-50',
                ],
                [
                    'route' => 'staff.feedback.view',
                    'label' => 'My Feedback',
                    'desc'  => 'Submit or review feedback',
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>',
                    'color' => 'text-emerald-600 bg-emerald-50',
                ],
            ] as $link)
            <a href="{{ route($link['route']) }}"
               class="flex items-center gap-4 px-6 py-5 hover:bg-amber-50/50 transition-colors group border-b border-stone-50 last:border-0">
                <div class="w-10 h-10 rounded-xl {{ $link['color'] }} flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $link['icon'] !!}</svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-stone-800 group-hover:text-amber-800 transition-colors">{{ $link['label'] }}</p>
                    <p class="text-xs text-stone-400 mt-0.5">{{ $link['desc'] }}</p>
                </div>
                <svg class="w-4 h-4 text-stone-300 group-hover:text-amber-400 flex-shrink-0 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Profile card + secondary links --}}
    <div class="space-y-4">

        {{-- Mini profile --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center ring-4 ring-amber-50 flex-shrink-0">
                    <span class="font-['Cormorant_Garamond'] text-2xl font-semibold text-amber-700">
                        {{ strtoupper(substr(session('name'), 0, 1)) }}
                    </span>
                </div>
                <div class="min-w-0">
                    <p class="font-medium text-stone-900 text-sm truncate">{{ session('name') }}</p>
                    <p class="text-xs text-stone-400 mt-0.5">Staff Member</p>
                </div>
            </div>
            <div class="space-y-1">
                <a href="{{ route('staff.profile.view') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-amber-50 transition-colors group">
                    <svg class="w-4 h-4 text-stone-400 group-hover:text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="text-sm text-stone-600 group-hover:text-amber-800 transition-colors">My Profile</span>
                </a>
                <a href="{{ route('staff.password.form') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-amber-50 transition-colors group">
                    <svg class="w-4 h-4 text-stone-400 group-hover:text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    <span class="text-sm text-stone-600 group-hover:text-amber-800 transition-colors">Change Password</span>
                </a>
            </div>
        </div>

        {{-- Apply leave CTA --}}
        <a href="{{ route('staff.leave.apply') }}"
           class="flex items-center gap-4 bg-stone-900 hover:bg-stone-700 transition-colors rounded-2xl px-6 py-5 group">
            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-white">Apply for Leave</p>
                <p class="text-xs text-stone-400 mt-0.5">Submit a new request</p>
            </div>
        </a>

    </div>
</div>

@endsection
