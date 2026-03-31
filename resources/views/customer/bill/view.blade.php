{{-- FILE PATH: resources/views/customer/bill/view.blade.php --}}
@extends('layouts.app')
@section('title', 'My Bills')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Finance</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">My Bills</h1>
</div>

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    @if($bills->isEmpty())
        <div class="px-8 py-20 text-center">
            <svg class="w-12 h-12 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-stone-400 text-sm">No bills found.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 bg-stone-50/60">
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Bill #</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Item</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Amount</th>
                        <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($bills as $bill)
                    <tr class="hover:bg-amber-50/30 transition-colors">
                        <td class="px-6 py-4 text-stone-400 text-xs">{{ $bill->Bill_id }}</td>
                        <td class="px-6 py-4 font-medium text-stone-800">{{ $bill->item->Item_name ?? '—' }}</td>
                        <td class="px-6 py-4 text-stone-500">{{ \Carbon\Carbon::parse($bill->Date)->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="font-['Cormorant_Garamond'] text-lg font-semibold text-stone-800">
                                ₹{{ number_format($bill->Total_amount) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($bill->Status == 1)
                                <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Paid</span>
                            @else
                                <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Unpaid</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($bills->hasPages())
        <div class="px-6 py-4 border-t border-stone-100">{{ $bills->links() }}</div>
        @endif
    @endif
</div>
@endsection
