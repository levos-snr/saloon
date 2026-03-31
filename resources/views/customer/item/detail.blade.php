{{-- FILE PATH: resources/views/customer/item/detail.blade.php --}}
@extends('layouts.app')
@section('title', $item->Item_name ?? 'Product Detail')
@section('content')

<div class="mb-6">
    <a href="{{ route('customer.items.view') }}"
       class="inline-flex items-center gap-1.5 text-xs text-stone-400 hover:text-amber-700 transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Products
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    {{-- Image --}}
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm flex items-center justify-center p-12 min-h-80">
        @if($item->Item_image && $item->Item_image !== 'default.jpg')
            <img src="{{ asset('storage/' . $item->Item_image) }}"
                 alt="{{ $item->Item_name }}"
                 class="max-h-64 max-w-full object-contain">
        @else
            <div class="text-center text-stone-300">
                <svg class="w-20 h-20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-sm">No Image</p>
            </div>
        @endif
    </div>

    {{-- Info --}}
    <div class="space-y-6">
        <div>
            <p class="text-xs uppercase tracking-widest text-amber-600 mb-2">
                {{ $item->category->Item_Cat_name ?? 'Product' }}
            </p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-900">
                {{ $item->Item_name }}
            </h1>
            <p class="text-stone-400 text-sm mt-1">by {{ $item->brand->Brand_name ?? 'N/A' }}</p>
        </div>

        <div>
            <span class="font-['Cormorant_Garamond'] text-4xl font-semibold text-amber-700">
                ₹{{ number_format($item->Item_price) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="bg-stone-50 rounded-xl p-4">
                <p class="text-xs uppercase tracking-widest text-stone-400 mb-1">Brand</p>
                <p class="font-medium text-stone-700 text-sm">{{ $item->brand->Brand_name ?? '—' }}</p>
            </div>
            <div class="bg-stone-50 rounded-xl p-4">
                <p class="text-xs uppercase tracking-widest text-stone-400 mb-1">Availability</p>
                @if($item->Item_stock > 0)
                    <p class="font-medium text-emerald-600 text-sm">{{ $item->Item_stock }} in stock</p>
                @else
                    <p class="font-medium text-red-500 text-sm">Out of Stock</p>
                @endif
            </div>
        </div>

        @if($item->Item_stock > 0)
        <form method="POST" action="{{ route('customer.cart.add') }}" class="flex gap-3">
            @csrf
            <input type="hidden" name="item_id" value="{{ $item->Item_id }}">
            <div class="flex items-center border border-stone-200 rounded-xl overflow-hidden">
                <button type="button" onclick="changeQty(-1)"
                        class="px-4 py-2.5 text-stone-500 hover:bg-stone-50 transition-colors text-lg">−</button>
                <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $item->Item_stock }}"
                       class="w-14 text-center text-sm text-stone-800 border-none outline-none py-2.5">
                <button type="button" onclick="changeQty(1)"
                        class="px-4 py-2.5 text-stone-500 hover:bg-stone-50 transition-colors text-lg">+</button>
            </div>
            <button type="submit"
                    class="flex-1 bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium py-2.5 rounded-xl transition-colors">
                Add to Cart
            </button>
        </form>
        @else
            <div class="bg-red-50 border border-red-100 text-red-500 text-sm px-5 py-3 rounded-xl text-center">
                This product is currently out of stock.
            </div>
        @endif
    </div>
</div>

<script>
function changeQty(delta) {
    const input = document.getElementById('qty');
    const val = parseInt(input.value) + delta;
    input.value = Math.min(Math.max(1, val), parseInt(input.max));
}
</script>
@endsection
