{{-- FILE PATH: resources/views/admin/item/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Inventory')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Inventory</h1>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.item-categories.view') }}"
           class="text-xs text-stone-500 hover:text-amber-700 border border-stone-200 hover:border-amber-300 px-4 py-2.5 rounded-lg transition-colors">
            Item Categories
        </a>
        <a href="{{ route('admin.brands.view') }}"
           class="text-xs text-stone-500 hover:text-amber-700 border border-stone-200 hover:border-amber-300 px-4 py-2.5 rounded-lg transition-colors">
            Brands
        </a>
        <a href="{{ route('admin.items.add') }}"
           class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-700 text-white text-xs font-medium px-5 py-2.5 rounded-lg transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Item
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <select name="category" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All Categories</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->Item_Cat_id }}" {{ request('category')==$cat->Item_Cat_id?'selected':'' }}>{{ $cat->Item_Cat_name }}</option>
        @endforeach
    </select>
    <select name="brand" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All Brands</option>
        @foreach($brands as $brand)
        <option value="{{ $brand->Brand_id }}" {{ request('brand')==$brand->Brand_id?'selected':'' }}>{{ $brand->Brand_name }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-stone-900 text-white text-xs font-medium px-5 py-2 rounded-xl hover:bg-stone-700 transition-colors">Filter</button>
    @if(request()->hasAny(['category','brand']))
    <a href="{{ route('admin.items.view') }}" class="text-sm text-stone-500 hover:text-stone-700 px-3 py-2">Clear</a>
    @endif
</form>

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Item</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Brand / Category</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Price</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Stock</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @forelse($items as $item)
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-stone-50 border border-stone-100 flex items-center justify-center flex-shrink-0">
                                @if($item->Item_image && $item->Item_image !== 'default.jpg')
                                    <img src="{{ asset('storage/'.$item->Item_image) }}" class="w-10 h-10 rounded-xl object-cover">
                                @else
                                    <svg class="w-5 h-5 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                                    </svg>
                                @endif
                            </div>
                            <p class="font-medium text-stone-800">{{ $item->Item_name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-stone-700">{{ $item->brand->Brand_name ?? '—' }}</p>
                        <p class="text-xs text-stone-400 mt-0.5">{{ $item->category->Item_Cat_name ?? '—' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-['Cormorant_Garamond'] text-lg font-semibold text-stone-800">₹{{ number_format($item->Item_price) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-medium {{ $item->Item_stock <= 5 ? 'text-red-500' : 'text-emerald-600' }}">
                            {{ $item->Item_stock }}
                        </span>
                        @if($item->Item_stock <= 5)
                            <span class="ml-1 text-xs text-red-400">Low</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($item->status)
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-stone-100 text-stone-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.items.edit', $item->Item_id) }}"
                               class="text-xs text-stone-500 hover:text-amber-700 transition-colors">Edit</a>
                            <form method="POST" action="{{ route('admin.items.delete', $item->Item_id) }}"
                                  onsubmit="return confirm('Delete this item?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-xs text-stone-300 hover:text-red-500 transition-colors">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-stone-400 text-sm">No items found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">{{ $items->links() }}</div>
    @endif
</div>
@endsection
