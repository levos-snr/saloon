{{-- FILE PATH: resources/views/customer/profile/view.blade.php --}}
@extends('layouts.app')
@section('title', 'My Profile')
@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <p class="subtle-label mb-1">Account</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">My Profile</h1>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('customer.profile.gallery') }}" class="secondary-btn text-xs px-4 py-2">Before & After Gallery</a>
        <a href="{{ route('customer.profile.edit') }}"
           class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-700 text-white text-xs font-medium px-5 py-2.5 rounded-lg transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 012.828 2.828L11.828 15.828a4 4 0 01-1.414.828l-3 1 1-3a4 4 0 01.828-1.414z"/>
            </svg>
            Edit Profile
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Avatar Card --}}
    <div class="glass-panel p-8 flex flex-col items-center text-center">
        <div class="w-24 h-24 rounded-full bg-amber-100 flex items-center justify-center mb-4 ring-4 ring-amber-50">
            <span class="font-['Cormorant_Garamond'] text-4xl font-semibold text-amber-700">
                {{ strtoupper(substr($user->F_name ?? 'U', 0, 1)) }}
            </span>
        </div>
        <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-stone-800">
            {{ $user->F_name }} {{ $user->L_name }}
        </h2>
        <p class="text-sm text-stone-400 mt-1">{{ $user->Email }}</p>
        <span class="mt-3 inline-flex items-center gap-1.5 text-emerald-700 text-xs font-medium bg-emerald-50 px-3 py-1 rounded-full">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active
        </span>

        <div class="w-full mt-6 pt-6 border-t border-stone-100 space-y-2">
            <a href="{{ route('customer.profile.edit') }}"
               class="block w-full text-center text-sm text-stone-600 hover:text-amber-700 py-2 rounded-lg hover:bg-amber-50 transition-colors">
                Edit Profile
            </a>
            <a href="{{ route('customer.password.form') }}"
               class="block w-full text-center text-sm text-stone-600 hover:text-amber-700 py-2 rounded-lg hover:bg-amber-50 transition-colors">
                Change Password
            </a>
        </div>
    </div>

    {{-- Details Card --}}
    <div class="lg:col-span-2 glass-panel overflow-hidden">
        <div class="px-8 py-5 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Personal Information</h3>
        </div>
        <div class="px-8 py-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

            @php
                $fields = [
                    ['label' => 'First Name',    'value' => $user->F_name],
                    ['label' => 'Last Name',     'value' => $user->L_name],
                    ['label' => 'Email Address', 'value' => $user->Email],
                    ['label' => 'Mobile',        'value' => $user->Mobile],
                    ['label' => 'Gender',        'value' => $user->Gender],
                    ['label' => 'City',          'value' => $user->City],
                    ['label' => 'House / Address','value' => $user->House_name],
                    ['label' => 'County',        'value' => $user->district->Dis_name ?? '—'],
                ];
            @endphp

            @foreach($fields as $field)
            <div>
                <p class="text-xs uppercase tracking-widest text-stone-400 mb-1">{{ $field['label'] }}</p>
                <p class="text-stone-800 font-medium text-sm">{{ $field['value'] ?? '—' }}</p>
            </div>
            @endforeach

        </div>

        <div class="px-8 py-5 border-t border-stone-100 bg-stone-50/50">
            <p class="text-xs text-stone-400">
                To delete your account permanently,
                <form method="POST" action="{{ route('customer.account.delete') }}" class="inline"
                      onsubmit="return confirm('Delete your account? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button class="text-red-500 hover:underline text-xs">click here</button>.
                </form>
            </p>
        </div>
    </div>
</div>

<div class="mt-8 glass-panel overflow-hidden">
    <div class="px-8 py-5 border-b border-stone-100">
        <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Personalized Promotions</h3>
    </div>
    <div class="p-6">
        @if(isset($offers) && $offers->count())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($offers as $offer)
                    <div class="rounded-xl border border-stone-200 bg-white/70 p-4">
                        <p class="text-xs text-stone-400 uppercase tracking-widest">{{ $offer->code }}</p>
                        <p class="font-medium text-stone-800 mt-1">{{ $offer->title }}</p>
                        <p class="text-sm text-stone-500 mt-1">{{ $offer->description }}</p>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-xs text-stone-400">{{ $offer->status }}</span>
                            @if(in_array($offer->status, ['generated', 'sent']))
                                <form method="POST" action="{{ route('customer.offers.redeem', $offer->Offer_id) }}">
                                    @csrf
                                    <button class="primary-btn text-xs px-3 py-1.5">Redeem</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-stone-500">No active promotions yet.</p>
        @endif
    </div>
</div>
@endsection
