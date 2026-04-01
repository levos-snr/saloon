{{-- FILE PATH: resources/views/admin/staff/detail.blade.php --}}
@extends('layouts.app')
@section('title', 'Staff Detail')
@section('content')

<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.staff.view') }}" class="text-stone-400 hover:text-stone-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin › Staff</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">{{ $member->F_name }} {{ $member->L_name }}</h1>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 text-center">
            <div class="w-20 h-20 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-4 ring-4 ring-purple-50">
                <span class="font-['Cormorant_Garamond'] text-3xl font-semibold text-purple-700">
                    {{ strtoupper(substr($member->F_name, 0, 1)) }}
                </span>
            </div>
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold">{{ $member->F_name }} {{ $member->L_name }}</h2>
            <p class="text-xs text-stone-400 mt-1">Staff Member</p>
            @if($member->staffDetails?->category)
                <span class="mt-2 inline-block text-xs bg-purple-50 text-purple-700 px-3 py-1 rounded-full">
                    {{ $member->staffDetails->category->Cat_name }}
                </span>
            @endif
            <div class="mt-3">
                @if($member->Status)
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-red-50 text-red-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>Inactive
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 text-center">
                <p class="font-['Cormorant_Garamond'] text-3xl font-semibold text-sky-700">{{ $appointmentCount }}</p>
                <p class="text-xs text-stone-400 mt-1">Total</p>
            </div>
            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 text-center">
                <p class="font-['Cormorant_Garamond'] text-3xl font-semibold text-emerald-700">{{ $completedCount }}</p>
                <p class="text-xs text-stone-400 mt-1">Done</p>
            </div>
            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 text-center">
                <p class="font-['Cormorant_Garamond'] text-3xl font-semibold text-amber-700">{{ $pendingLeaves }}</p>
                <p class="text-xs text-stone-400 mt-1">Leaves</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 space-y-2">
            <a href="{{ route('admin.staff.edit', $member->Reg_id) }}"
               class="block w-full text-center text-sm font-medium bg-stone-900 hover:bg-stone-700 text-white py-2.5 rounded-xl transition-colors">
                Edit Profile
            </a>
            <form method="POST" action="{{ route('admin.staff.toggle', $member->Reg_id) }}">
                @csrf
                <button class="w-full text-sm font-medium py-2.5 rounded-xl border transition-colors
                    {{ $member->Status ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                    {{ $member->Status ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Personal Information</h3>
            </div>
            <div class="divide-y divide-stone-50">
                @foreach([
                    ['label'=>'Email',   'value'=>$member->Email],
                    ['label'=>'Mobile',  'value'=>$member->Mobile],
                    ['label'=>'Gender',  'value'=>$member->Gender],
                    ['label'=>'Address', 'value'=>$member->House_name.', '.$member->City],
                    ['label'=>'District','value'=>$member->district->Dis_name ?? '—'],
                ] as $f)
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-xs uppercase tracking-widest text-stone-400">{{ $f['label'] }}</span>
                    <span class="text-sm text-stone-800 font-medium">{{ $f['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @if($member->staffDetails)
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Professional Details</h3>
            </div>
            <div class="divide-y divide-stone-50">
                @foreach([
                    ['label'=>'Specialisation','value'=>$member->staffDetails->category->Cat_name ?? '—'],
                    ['label'=>'Qualification', 'value'=>$member->staffDetails->Qualification],
                    ['label'=>'University',    'value'=>$member->staffDetails->University],
                    ['label'=>'Year of Pass',  'value'=>$member->staffDetails->Year_of_pass],
                    ['label'=>'Experience',    'value'=>$member->staffDetails->Experience],
                ] as $f)
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-xs uppercase tracking-widest text-stone-400">{{ $f['label'] }}</span>
                    <span class="text-sm text-stone-800 font-medium">{{ $f['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
