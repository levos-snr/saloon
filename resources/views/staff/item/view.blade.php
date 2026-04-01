{{-- FILE PATH: resources/views/staff/item/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Products')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Inventory</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Products</h1>
</div>

@if($items->isEmpty())
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm px-8 py-20 text-center">
        <svg class="w-12 h-12 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
        </svg>
        <p class="text-stone-400 text-sm">No products in inventory.</p>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($items as $item)
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow group">
            {{-- Image placeholder --}}
            <div class="aspect-square bg-stone-50 flex items-center justify-center border-b border-stone-100">
                @if($item->Item_image && $item->Item_image !== 'default.jpg')
                    <img src="{{ asset('storage/' . $item->Item_image) }}"
                         alt="{{ $item->Item_name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                    <svg class="w-12 h-12 text-stone-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                @endif
            </div>

            <div class="p-5">
                <p class="text-xs text-stone-400 mb-1">{{ $item->brand->Brand_name ?? '—' }} · {{ $item->category->Item_Cat_name ?? '—' }}</p>
                <h4 class="font-['Cormorant_Garamond'] text-xl font-semibold text-stone-900 mb-3">{{ $item->Item_name }}</h4>

                <div class="flex items-center justify-between">
                    <span class="font-['Cormorant_Garamond'] text-2xl font-semibold text-amber-700">
                        ₹{{ number_format($item->Item_price) }}
                    </span>
                    <div class="text-right">
                        <p class="text-xs text-stone-400">In stock</p>
                        <p class="text-sm font-medium {{ $item->Item_stock <= 5 ? 'text-red-500' : 'text-emerald-600' }}">
                            {{ $item->Item_stock }}
                        </p>
                    </div>
                </div>

                @if($item->Item_stock <= 5)
                <div class="mt-3 text-xs text-red-500 bg-red-50 px-3 py-1.5 rounded-lg text-center">
                    Low stock — only {{ $item->Item_stock }} left
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    @if($items->hasPages())
    <div class="mt-8">{{ $items->links() }}</div>
    @endif
@endif
@endsection
