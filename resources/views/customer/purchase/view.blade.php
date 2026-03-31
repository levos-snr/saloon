{{-- FILE PATH: resources/views/customer/purchase/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Purchase History')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">History</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Purchase History</h1>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    @if($purchases->isEmpty())
        <div class="px-8 py-20 text-center">
            <svg class="w-12 h-12 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <p class="text-stone-400 text-sm mb-5">No purchases yet.</p>
            <a href="{{ route('customer.items.view') }}"
               class="inline-block bg-stone-900 text-white text-xs px-5 py-2.5 rounded-lg hover:bg-stone-700 transition-colors">
                Shop Products
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50/60">
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">#</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Product</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Qty</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Total</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($purchases as $p)
                    <tr class="hover:bg-amber-50/30 transition-colors">
                        <td class="px-6 py-4 text-stone-400 text-xs">{{ $p->Pur_id }}</td>
                        <td class="px-6 py-4 font-medium text-stone-800">{{ $p->item->Item_name ?? '—' }}</td>
                        <td class="px-6 py-4 text-stone-500">{{ \Carbon\Carbon::parse($p->Date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-stone-600">{{ $p->Quantity }}</td>
                        <td class="px-6 py-4">
                            <span class="font-['Cormorant_Garamond'] text-lg font-semibold text-stone-800">
                                ₹{{ number_format($p->Total) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($p->Status == 1)
                                <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Paid</span>
                            @else
                                <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($purchases->hasPages())
        <div class="px-6 py-4 border-t border-stone-100">{{ $purchases->links() }}</div>
        @endif
    @endif
</div>
@endsection
