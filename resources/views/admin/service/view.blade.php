@extends('layouts.app')

@section('title', 'Manage Services')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Service Management</h1>
    </div>
    <a href="{{ route('admin.services.add') }}" class="bg-stone-900 hover:bg-stone-800 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors">
        + Add Service
    </a>
</div>

<div class="bg-white rounded-xl border border-stone-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50">
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">ID</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Service Name</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Category</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Price (₹)</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="text-right px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @forelse($services as $service)
                <tr class="hover:bg-stone-50 transition-colors">
                    <td class="px-6 py-4 text-stone-400">{{ $service->ser_cat_id }}</td>
                    <td class="px-6 py-4 font-medium text-stone-800">{{ $service->ser_cat_name }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ $service->serviceCategory->Cat_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-stone-700">{{ $service->ser_cat_price }}</td>
                    <td class="px-6 py-4">
                        @if($service->status == 1)
                            <span class="inline-flex items-center gap-1.5 text-emerald-700 text-xs font-medium bg-emerald-50 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-red-600 text-xs font-medium bg-red-50 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.services.edit', $service->ser_cat_id) }}" class="text-amber-600 hover:text-amber-700 text-xs font-medium mr-3 transition-colors">Edit</a>
                        <form method="POST" action="{{ route('admin.services.delete', $service->ser_cat_id) }}" class="inline" onsubmit="return confirm('Are you sure?');">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 text-xs font-medium transition-colors">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-stone-400 text-sm">No services found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">
        {{ $services->links() }}
    </div>
    @endif
</div>
@endsection
