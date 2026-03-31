{{-- FILE PATH: resources/views/customer/cart/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Shopping Cart')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Shop</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Shopping Cart</h1>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">{{ session('error') }}</div>
@endif

@if(empty($cart))
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm px-8 py-20 text-center">
        <svg class="w-14 h-14 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <p class="text-stone-400 text-sm mb-5">Your cart is empty.</p>
        <a href="{{ route('customer.items.view') }}"
           class="inline-block bg-stone-900 text-white text-xs font-medium px-6 py-2.5 rounded-lg hover:bg-stone-700 transition-colors">
            Browse Products
        </a>
    </div>
@else
    @php $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart)); @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Items --}}
        <div class="lg:col-span-2 space-y-3">
            @foreach($cart as $id => $item)
            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 flex items-center gap-5">
                <div class="w-14 h-14 rounded-xl bg-stone-50 border border-stone-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-stone-800 truncate">{{ $item['name'] }}</p>
                    <p class="text-xs text-stone-400 mt-0.5">₹{{ number_format($item['price']) }} each</p>
                </div>
                <div class="flex items-center gap-4 flex-shrink-0">
                    <span class="text-sm font-medium text-stone-600">× {{ $item['quantity'] }}</span>
                    <span class="font-['Cormorant_Garamond'] text-xl font-semibold text-stone-800">
                        ₹{{ number_format($item['price'] * $item['quantity']) }}
                    </span>
                    <form method="POST" action="{{ route('customer.cart.remove', $id) }}">
                        @csrf @method('DELETE')
                        <button class="text-stone-300 hover:text-red-400 transition-colors p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Summary --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 h-fit">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold mb-5">Order Summary</h3>

            <div class="space-y-3 mb-5">
                <div class="flex justify-between text-sm text-stone-500">
                    <span>Items ({{ count($cart) }})</span>
                    <span>₹{{ number_format($total) }}</span>
                </div>
                <div class="flex justify-between text-sm text-stone-500">
                    <span>Tax</span>
                    <span>₹0</span>
                </div>
                <div class="pt-3 border-t border-stone-100 flex justify-between">
                    <span class="font-medium text-stone-800">Total</span>
                    <span class="font-['Cormorant_Garamond'] text-2xl font-semibold text-amber-700">₹{{ number_format($total) }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('customer.checkout') }}">
                @csrf
                <button type="submit"
                        class="w-full bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium py-3 rounded-xl transition-colors">
                    Checkout
                </button>
            </form>

            <a href="{{ route('customer.items.view') }}"
               class="block text-center text-xs text-stone-400 hover:text-stone-600 mt-4 transition-colors">
                ← Continue Shopping
            </a>
        </div>
    </div>
@endif
@endsection
