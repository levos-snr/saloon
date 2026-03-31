@extends('layouts.app')

@section('title', 'About - Salon Management')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-10">
        <p class="text-xs tracking-[0.3em] text-amber-600 uppercase mb-2">Our Story</p>
        <h1 class="font-['Cormorant_Garamond'] text-5xl font-semibold">About Us</h1>
    </div>

    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-10 space-y-8">
        <section>
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-3 text-amber-700">Our Mission</h3>
            <p class="text-stone-500 leading-relaxed">We are dedicated to providing a seamless online platform for salon management, connecting customers with professional beauty services and premium products.</p>
        </section>

        <hr class="border-stone-100">

        <section>
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-4 text-amber-700">Our Services</h3>
            <ul class="space-y-2">
                @foreach ([
                    ['Hair Treatments', 'Hair cuts, coloring, straightening, smoothening, and more'],
                    ['Nail Treatments', 'Manicures, pedicures, gel polish, and nail art'],
                    ['Bridal Services', 'Complete bridal packages with makeup, mehendi, and styling'],
                    ['Spa Services', 'Relaxing body and full massage treatments'],
                    ['Face Treatments', 'Facials, makeup, and skincare services'],
                ] as [$title, $desc])
                <li class="flex gap-3 items-start">
                    <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
                    <span class="text-sm text-stone-600"><strong class="text-stone-800">{{ $title }}:</strong> {{ $desc }}</span>
                </li>
                @endforeach
            </ul>
        </section>

        <hr class="border-stone-100">

        <section>
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-3 text-amber-700">Our Products</h3>
            <p class="text-stone-500 leading-relaxed">We offer high-quality beauty and salon products from top brands including Loreal, Lakme, Dove, Pantene, and more.</p>
        </section>

        <hr class="border-stone-100">

        <section>
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-4 text-amber-700">Why Choose Us?</h3>
            <ul class="space-y-2">
                @foreach (['Professional and trained staff', 'Quality products and services', 'Convenient online booking system', 'Easy payment options', 'Customer support and feedback system'] as $reason)
                <li class="flex gap-3 items-center">
                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-sm text-stone-600">{{ $reason }}</span>
                </li>
                @endforeach
            </ul>
        </section>

        <hr class="border-stone-100">

        <section>
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-3 text-amber-700">Contact Us</h3>
            <address class="not-italic text-sm text-stone-500 space-y-1">
                <p>Email: <a href="mailto:info@salon.com" class="text-amber-600 hover:underline">info@salon.com</a></p>
                <p>Phone: +1 234 567 8900</p>
                <p>Address: 123 Beauty Street, Your City</p>
            </address>
        </section>
    </div>
</div>
@endsection
