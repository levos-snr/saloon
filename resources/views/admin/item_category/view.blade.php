{{-- FILE PATH: resources/views/admin/item_category/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Item Categories')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin › Inventory</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Item Categories</h1>
    </div>
    <a href="{{ route('admin.item-categories.add') }}"
       class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-700 text-white text-xs font-medium px-5 py-2.5 rounded-lg transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Category
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Category Name</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Description</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Items</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @forelse($categories as $cat)
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-6 py-4 font-medium text-stone-800">{{ $cat->Item_Cat_name }}</td>
                    <td class="px-6 py-4 text-stone-500 text-xs">{{ $cat->Description ?? '—' }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ $cat->items_count }}</td>
                    <td class="px-6 py-4">
                        @if($cat->Status)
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
                            <a href="{{ route('admin.item-categories.edit', $cat->Item_Cat_id) }}"
                               class="text-xs text-stone-500 hover:text-amber-700 transition-colors">Edit</a>
                            <form method="POST" action="{{ route('admin.item-categories.delete', $cat->Item_Cat_id) }}"
                                  onsubmit="return confirm('Delete this category?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-xs text-stone-300 hover:text-red-500 transition-colors">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-stone-400 text-sm">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
