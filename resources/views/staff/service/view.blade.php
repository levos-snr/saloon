{{-- FILE PATH: resources/views/staff/service/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Services')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Services</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Services Catalogue</h1>
</div>

{{-- Staff specialisation badge --}}
@if($staff && $staff->category)
<div class="mb-6 bg-amber-50 border border-amber-100 rounded-2xl px-6 py-4 flex items-center gap-4">
    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
        </svg>
    </div>
    <div>
        <p class="text-xs uppercase tracking-widest text-amber-600 mb-0.5">Your Specialisation</p>
        <p class="font-['Cormorant_Garamond'] text-xl font-semibold text-amber-900">{{ $staff->category->Cat_name }}</p>
    </div>
</div>
@endif

{{-- All service categories --}}
<div class="space-y-5">
    @forelse($services as $category)
    @php
        $isSpecialisation = $staff && $staff->category && $staff->category->Cat_id === $category->Cat_id;
    @endphp
    <div class="bg-white rounded-2xl border {{ $isSpecialisation ? 'border-amber-200 ring-1 ring-amber-100' : 'border-stone-100' }} shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b {{ $isSpecialisation ? 'border-amber-100 bg-amber-50/40' : 'border-stone-100' }} flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">{{ $category->Cat_name }}</h3>
                @if($isSpecialisation)
                    <span class="text-xs bg-amber-100 text-amber-700 px-2.5 py-0.5 rounded-full">Your Specialty</span>
                @endif
            </div>
            <span class="text-xs text-stone-400">{{ $category->serviceSubcategories->count() }} services</span>
        </div>

        @if($category->serviceSubcategories->isNotEmpty())
        <div class="divide-y divide-stone-50">
            @foreach($category->serviceSubcategories as $sub)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-stone-50/50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-1.5 rounded-full {{ $isSpecialisation ? 'bg-amber-400' : 'bg-stone-300' }}"></div>
                    <span class="text-sm text-stone-700">{{ $sub->ser_cat_name }}</span>
                </div>
                <span class="font-['Cormorant_Garamond'] text-lg font-semibold text-stone-800">
                    ₹{{ number_format($sub->ser_cat_price) }}
                </span>
            </div>
            @endforeach
        </div>
        @else
        <div class="px-6 py-6 text-center">
            <p class="text-stone-400 text-sm">No services listed in this category.</p>
        </div>
        @endif
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm px-8 py-20 text-center">
        <p class="text-stone-400 text-sm">No services available.</p>
    </div>
    @endforelse
</div>
@endsection
