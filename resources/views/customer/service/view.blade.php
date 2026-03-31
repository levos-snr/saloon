@extends('layouts.app')

@section('title', 'Our Services')

@section('content')
<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Book</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Our Services</h1>
</div>

<div class="space-y-8">
    @foreach($categories as $category)
    <div class="bg-white rounded-xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-stone-900 border-b border-stone-800">
            <h4 class="font-['Cormorant_Garamond'] text-xl font-semibold text-amber-300 tracking-wide">{{ $category->Cat_name }}</h4>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($category->serviceSubcategories as $service)
                <div class="border border-stone-100 rounded-xl p-5 hover:border-amber-200 hover:bg-amber-50/30 transition-colors flex items-center justify-between">
                    <div>
                        <h5 class="font-medium text-stone-800 mb-0.5">{{ $service->ser_cat_name }}</h5>
                        <p class="font-['Cormorant_Garamond'] text-xl font-semibold text-amber-700">₹{{ $service->ser_cat_price }}</p>
                    </div>
                    <a href="{{ route('customer.appointments.create') }}"
                        class="bg-stone-900 hover:bg-stone-800 text-white px-4 py-2 rounded-lg text-xs font-medium transition-colors whitespace-nowrap">
                        Book Now
                    </a>
                </div>
                @empty
                <p class="text-stone-400 text-sm col-span-2 py-2">No services available in this category.</p>
                @endforelse
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
