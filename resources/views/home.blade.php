@extends('layouts.app')

@section('title', 'Home - Salon Management')

@section('content')
{{-- Hero --}}
<section class="relative rounded-2xl overflow-hidden bg-stone-900 text-white mb-16" style="min-height: 420px;">
    <div class="absolute inset-0 bg-gradient-to-br from-stone-900 via-stone-800 to-amber-950 opacity-90"></div>
    <div class="relative z-10 flex flex-col justify-center h-full px-10 py-20">
        <p class="text-xs tracking-[0.3em] text-amber-400 uppercase mb-4">Welcome to</p>
        <h1 class="font-['Cormorant_Garamond'] text-5xl md:text-7xl font-semibold leading-tight mb-4">
            Salon<br><span class="italic text-amber-300">Management</span>
        </h1>
        <p class="text-stone-400 text-lg mb-8 max-w-xl">Your premier destination for professional salon services — booking, products, and management in one place.</p>
        <div class="flex flex-wrap gap-3">
            @if (session('user_id'))
                <a href="{{ route('dashboard') }}" class="inline-block bg-amber-600 hover:bg-amber-500 text-white px-8 py-3 rounded-lg text-sm font-medium transition-colors">
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-block bg-amber-600 hover:bg-amber-500 text-white px-8 py-3 rounded-lg text-sm font-medium transition-colors">
                    Login
                </a>
                <a href="{{ route('register') }}" class="inline-block border border-stone-500 hover:border-amber-400 hover:text-amber-300 text-stone-300 px-8 py-3 rounded-lg text-sm font-medium transition-colors">
                    Register
                </a>
            @endif
        </div>
    </div>
</section>

{{-- Feature cards --}}
<section class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl p-8 border border-stone-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center mb-5">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h5 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-2">Professional Services</h5>
        <p class="text-stone-500 text-sm leading-relaxed">Book appointments with experienced staff for hair, nails, spa, and beauty treatments.</p>
    </div>
    <div class="bg-white rounded-xl p-8 border border-stone-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center mb-5">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
        </div>
        <h5 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-2">Quality Products</h5>
        <p class="text-stone-500 text-sm leading-relaxed">Shop premium salon products from top brands to maintain your beauty routine at home.</p>
    </div>
    <div class="bg-white rounded-xl p-8 border border-stone-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center mb-5">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <h5 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-2">Easy Management</h5>
        <p class="text-stone-500 text-sm leading-relaxed">Manage appointments, purchases, and payments conveniently through our online platform.</p>
    </div>
</section>
@endsection
