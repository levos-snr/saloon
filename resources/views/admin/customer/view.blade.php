{{-- FILE PATH: resources/views/admin/customer/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Manage Customers')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Customers</h1>
    </div>
    <span class="text-xs text-stone-400 bg-stone-100 px-3 py-1.5 rounded-lg">{{ $customers->total() }} total</span>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    @if($customers->isEmpty())
        <div class="px-8 py-20 text-center">
            <p class="text-stone-400 text-sm">No customers registered yet.</p>
        </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Customer</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Contact</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">District</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @foreach($customers as $customer)
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-semibold text-amber-700">{{ strtoupper(substr($customer->F_name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-stone-800">{{ $customer->F_name }} {{ $customer->L_name }}</p>
                                <p class="text-xs text-stone-400">#{{ $customer->Reg_id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-stone-700">{{ $customer->Email }}</p>
                        <p class="text-xs text-stone-400 mt-0.5">{{ $customer->Mobile }}</p>
                    </td>
                    <td class="px-6 py-4 text-stone-500 text-sm">{{ $customer->district->Dis_name ?? '—' }}</td>
                    <td class="px-6 py-4">
                        @if($customer->Status)
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-red-50 text-red-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.customers.detail', $customer->Reg_id) }}"
                               class="text-xs text-stone-500 hover:text-amber-700 transition-colors px-2 py-1 rounded border border-stone-200 hover:border-amber-300">
                                View
                            </a>
                            <form method="POST" action="{{ route('admin.customers.toggle', $customer->Reg_id) }}" class="inline">
                                @csrf
                                <button class="text-xs px-2 py-1 rounded border transition-colors
                                    {{ $customer->Status
                                        ? 'border-red-200 text-red-500 hover:bg-red-50'
                                        : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}">
                                    {{ $customer->Status ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.customers.delete', $customer->Reg_id) }}"
                                  onsubmit="return confirm('Permanently delete this customer?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-xs text-stone-300 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">{{ $customers->links() }}</div>
    @endif
    @endif
</div>
@endsection
