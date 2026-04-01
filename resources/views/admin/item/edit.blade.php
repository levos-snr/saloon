{{-- FILE PATH: resources/views/admin/item/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Item')
@section('content')

<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.items.view') }}" class="text-stone-400 hover:text-stone-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin › Inventory</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Edit: {{ $item->Item_name }}</h1>
    </div>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-8 py-5 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Update Item</h3>
        </div>
        <form method="POST" action="{{ route('admin.items.update', $item->Item_id) }}" enctype="multipart/form-data" class="px-8 py-6 space-y-5">
            @csrf @method('PUT')
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                    <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Item Name</label>
                <input type="text" name="item_name" value="{{ old('item_name', $item->Item_name) }}"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                @error('item_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Brand</label>
                    <select name="brand" class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:border-amber-400 outline-none">
                        @foreach($brands as $brand)
                        <option value="{{ $brand->Brand_id }}" {{ old('brand',$item->Brand_id)==$brand->Brand_id?'selected':'' }}>{{ $brand->Brand_name }}</option>
                        @endforeach
                    </select>
                    @error('brand')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Category</label>
                    <select name="category" class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:border-amber-400 outline-none">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->Item_Cat_id }}" {{ old('category',$item->Item_Cat_id)==$cat->Item_Cat_id?'selected':'' }}>{{ $cat->Item_Cat_name }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Price (₹)</label>
                    <input type="number" name="price" value="{{ old('price', $item->Item_price) }}" min="1"
                           class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                    @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Stock Quantity</label>
                    <input type="number" name="stock" value="{{ old('stock', $item->Item_stock) }}" min="0"
                           class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                    @error('stock')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Product Image</label>
                @if($item->Item_image && $item->Item_image !== 'default.jpg')
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$item->Item_image) }}" class="w-20 h-20 rounded-xl object-cover border border-stone-100">
                        <p class="text-xs text-stone-400 mt-1">Current image. Upload new to replace.</p>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-600 focus:border-amber-400 outline-none transition-colors file:mr-3 file:border-0 file:bg-stone-100 file:text-xs file:text-stone-600 file:rounded-lg file:px-3 file:py-1 file:cursor-pointer">
                @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="status" id="status" value="1" {{ $item->status ? 'checked' : '' }}
                       class="w-4 h-4 accent-amber-600">
                <label for="status" class="text-sm text-stone-600">Active / Available</label>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                    Save Changes
                </button>
                <a href="{{ route('admin.items.view') }}" class="text-sm text-stone-500 hover:text-stone-700">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
