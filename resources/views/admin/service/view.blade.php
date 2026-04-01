{{-- FILE PATH: resources/views/admin/service/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Services')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Services</h1>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.service.categories') }}"
           class="text-xs text-stone-500 hover:text-amber-700 border border-stone-200 hover:border-amber-300 px-4 py-2.5 rounded-lg transition-colors">
            Manage Categories
        </a>
        <a href="{{ route('admin.services.add') }}"
           class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-700 text-white text-xs font-medium px-5 py-2.5 rounded-lg transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Service
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<form method="GET" class="flex gap-3 mb-6">
    <select name="category" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All Categories</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->Cat_id }}" {{ request('category')==$cat->Cat_id?'selected':'' }}>{{ $cat->Cat_name }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-stone-900 text-white text-xs font-medium px-5 py-2 rounded-xl hover:bg-stone-700 transition-colors">Filter</button>
    @if(request('category'))
    <a href="{{ route('admin.services.view') }}" class="text-sm text-stone-500 hover:text-stone-700 px-3 py-2">Clear</a>
    @endif
</form>

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Service Name</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Category</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Price</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @forelse($services as $service)
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-6 py-4 font-medium text-stone-800">{{ $service->ser_cat_name }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ $service->serviceCategory->Cat_name ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="font-['Cormorant_Garamond'] text-lg font-semibold text-stone-800">₹{{ number_format($service->ser_cat_price) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($service->status)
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
                            <a href="{{ route('admin.services.edit', $service->ser_cat_id) }}"
                               class="text-xs text-stone-500 hover:text-amber-700 transition-colors">Edit</a>
                            <form method="POST" action="{{ route('admin.services.delete', $service->ser_cat_id) }}"
                                  onsubmit="return confirm('Delete this service?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-xs text-stone-300 hover:text-red-500 transition-colors">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-stone-400 text-sm">No services found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">{{ $services->links() }}</div>
    @endif
</div>
@endsection
