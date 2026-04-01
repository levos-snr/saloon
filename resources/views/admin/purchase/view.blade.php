{{-- FILE PATH: resources/views/admin/purchase/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Purchases')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Purchases</h1>
    </div>
    <a href="{{ route('admin.bills.view') }}"
       class="text-xs text-stone-500 hover:text-amber-700 border border-stone-200 hover:border-amber-300 px-4 py-2.5 rounded-lg transition-colors">
        View Bills
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<form method="GET" class="flex gap-3 mb-6">
    <select name="status" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All Statuses</option>
        <option value="0" {{ request('status')==='0'?'selected':'' }}>Pending</option>
        <option value="1" {{ request('status')==='1'?'selected':'' }}>Paid</option>
    </select>
    <button type="submit" class="bg-stone-900 text-white text-xs font-medium px-5 py-2 rounded-xl hover:bg-stone-700 transition-colors">Filter</button>
    @if(request()->has('status'))
    <a href="{{ route('admin.purchases.view') }}" class="text-sm text-stone-500 hover:text-stone-700 px-3 py-2">Clear</a>
    @endif
</form>

<div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
    @if($purchases->isEmpty())
        <div class="px-8 py-20 text-center"><p class="text-stone-400 text-sm">No purchases found.</p></div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Ref #</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Customer</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Item</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Qty</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Total</th>
                    <th class="text-left px-6 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @foreach($purchases as $purchase)
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-6 py-4 text-stone-400 text-xs">#{{ $purchase->Pur_id }}</td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-stone-800">{{ $purchase->customer->F_name ?? '—' }} {{ $purchase->customer->L_name ?? '' }}</p>
                    </td>
                    <td class="px-6 py-4 text-stone-600">{{ $purchase->item->Item_name ?? '—' }}</td>
                    <td class="px-6 py-4 text-stone-600">{{ $purchase->Quantity }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ \Carbon\Carbon::parse($purchase->Date)->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="font-['Cormorant_Garamond'] text-lg font-semibold text-stone-800">₹{{ number_format($purchase->Total) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($purchase->Status)
                            <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Paid</span>
                        @else
                            <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">Pending</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(!$purchase->Status)
                        <form method="POST" action="{{ route('admin.purchases.status', $purchase->Pur_id) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="1">
                            <button class="text-xs text-emerald-600 hover:text-emerald-800 px-2.5 py-1 rounded border border-emerald-200 hover:bg-emerald-50 transition-colors">
                                Mark Paid
                            </button>
                        </form>
                        @else
                            <span class="text-xs text-stone-300">—</span>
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
