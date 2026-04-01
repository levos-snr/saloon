{{-- FILE PATH: resources/views/staff/profile/view.blade.php --}}
@extends('layouts.app')
@section('title', 'My Profile')
@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Account</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">My Profile</h1>
    </div>
    <a href="{{ route('staff.profile.edit') }}"
       class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-700 text-white text-xs font-medium px-5 py-2.5 rounded-lg transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        Edit Profile
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Avatar & quick actions --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex flex-col items-center text-center">
            <div class="w-24 h-24 rounded-full bg-amber-100 flex items-center justify-center mb-4 ring-4 ring-amber-50">
                @if($user->Image && $user->Image !== 'default.jpg')
                    <img src="{{ asset('storage/' . $user->Image) }}" alt="Profile"
                         class="w-24 h-24 rounded-full object-cover">
                @else
                    <span class="font-['Cormorant_Garamond'] text-4xl font-semibold text-amber-700">
                        {{ strtoupper(substr($user->F_name, 0, 1)) }}
                    </span>
                @endif
            </div>
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-stone-900">
                {{ $user->F_name }} {{ $user->L_name }}
            </h2>
            <p class="text-xs text-stone-400 mt-1">Staff Member</p>
            @if($user->staffDetails && $user->staffDetails->category)
                <span class="mt-2 inline-block text-xs bg-amber-50 text-amber-700 px-3 py-1 rounded-full">
                    {{ $user->staffDetails->category->Cat_name }}
                </span>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 space-y-2">
            <p class="text-xs uppercase tracking-widest text-stone-400 mb-3">Quick Actions</p>
            <a href="{{ route('staff.profile.edit') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-amber-50 transition-colors group">
                <svg class="w-4 h-4 text-stone-400 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span class="text-sm text-stone-600 group-hover:text-amber-800">Edit Profile</span>
            </a>
            <a href="{{ route('staff.password.form') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-amber-50 transition-colors group">
                <svg class="w-4 h-4 text-stone-400 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
                <span class="text-sm text-stone-600 group-hover:text-amber-800">Change Password</span>
            </a>
        </div>
    </div>

    {{-- Personal details --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Personal Information</h3>
            </div>
            <div class="divide-y divide-stone-50">
                @foreach([
                    ['label' => 'First Name',    'value' => $user->F_name],
                    ['label' => 'Last Name',     'value' => $user->L_name],
                    ['label' => 'Email',         'value' => $user->Email],
                    ['label' => 'Mobile',        'value' => $user->Mobile],
                    ['label' => 'Gender',        'value' => $user->Gender],
                    ['label' => 'Address',       'value' => $user->House_name . ', ' . $user->City],
                ] as $field)
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-xs uppercase tracking-widest text-stone-400">{{ $field['label'] }}</span>
                    <span class="text-sm text-stone-800 font-medium">{{ $field['value'] ?? '—' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        @if($user->staffDetails)
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Professional Details</h3>
            </div>
            <div class="divide-y divide-stone-50">
                @foreach([
                    ['label' => 'Specialisation',  'value' => $user->staffDetails->category->Cat_name ?? '—'],
                    ['label' => 'Qualification',   'value' => $user->staffDetails->Qualification],
                    ['label' => 'University',      'value' => $user->staffDetails->University],
                    ['label' => 'Year of Passing', 'value' => $user->staffDetails->Year_of_pass],
                    ['label' => 'Experience',      'value' => $user->staffDetails->Experience],
                ] as $field)
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-xs uppercase tracking-widest text-stone-400">{{ $field['label'] }}</span>
                    <span class="text-sm text-stone-800 font-medium">{{ $field['value'] ?? '—' }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
