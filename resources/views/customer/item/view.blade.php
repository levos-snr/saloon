@extends('layouts.app')

@section('title', 'Shop Products')

@section('content')
<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Store</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Shop Products</h1>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($items as $item)
    <div class="bg-white rounded-xl border border-stone-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col">
        {{-- Image --}}
        <div class="h-48 bg-stone-50 flex items-center justify-center border-b border-stone-100">
            @if($item->Item_image && $item->Item_image !== 'default.jpg')
                <img src="{{ asset('storage/' . $item->Item_image) }}" alt="{{ $item->Item_name }}" class="max-h-full max-w-full object-contain p-4">
            @else
                <div class="text-stone-300 flex flex-col items-center gap-2">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-xs">No Image</span>
                </div>
            @endif
        </div>

        <div class="p-5 flex-1 flex flex-col">
            <h5 class="font-['Cormorant_Garamond'] text-xl font-semibold mb-1">{{ $item->Item_name }}</h5>
            <p class="text-xs text-stone-400 mb-3">{{ $item->brand->Brand_name ?? 'N/A' }} · {{ $item->category->Item_Cat_name ?? 'N/A' }}</p>

            <div class="flex items-center justify-between mt-auto">
                <span class="font-['Cormorant_Garamond'] text-2xl font-semibold text-stone-800">₹{{ $item->Item_price }}</span>
                @if($item->Item_stock > 0)
                    <span class="text-xs text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">{{ $item->Item_stock }} in stock</span>
                @else
                    <span class="text-xs text-red-500 bg-red-50 px-2.5 py-1 rounded-full">Out of Stock</span>
                @endif
            </div>
        </div>

        <div class="px-5 pb-5 flex gap-2">
            <a href="{{ route('customer.items.detail', $item->Item_id) }}" class="flex-1 text-center border border-stone-200 hover:border-stone-300 text-stone-600 hover:text-stone-800 py-2 rounded-lg text-xs font-medium transition-colors">
                View Details
            </a>
            @if($item->Item_stock > 0)
                <form method="POST" action="{{ route('customer.cart.add') }}" class="flex gap-1 flex-1">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->Item_id }}">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $item->Item_stock }}"
                        class="w-14 border border-stone-200 rounded-lg text-xs text-center focus:border-amber-400 outline-none px-1">
                    <button class="flex-1 bg-stone-900 hover:bg-stone-800 text-white py-2 rounded-lg text-xs font-medium transition-colors">
                        Add
                    </button>
                </form>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-3">
        <div class="bg-amber-50 border border-amber-100 text-amber-700 rounded-xl px-6 py-8 text-center text-sm">
            No products available at this time.
        </div>
    </div>
    @endforelse
</div>

@if($items->hasPages())
<div class="mt-8">
    {{ $items->links() }}
</div>
@endif
@endsection
