@extends('layouts.app')

@section('title', 'Manage Customers')

@section('content')
<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Customer Management</h1>
</div>

<div class="bg-white rounded-xl border border-stone-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50">
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">ID</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Name</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Email</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Mobile</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">District</th>
                    <th class="text-left px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="text-right px-6 py-4 text-xs uppercase tracking-widest text-stone-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @forelse($customers as $customer)
                <tr class="hover:bg-stone-50 transition-colors">
                    <td class="px-6 py-4 text-stone-400">{{ $customer->Reg_id }}</td>
                    <td class="px-6 py-4 font-medium text-stone-800">{{ $customer->F_name }} {{ $customer->L_name }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ $customer->Email }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ $customer->Mobile }}</td>
                    <td class="px-6 py-4 text-stone-500">{{ $customer->district->Dis_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        @if($customer->Status == 1)
                            <span class="inline-flex items-center gap-1.5 text-emerald-700 text-xs font-medium bg-emerald-50 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-amber-700 text-xs font-medium bg-amber-50 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>Pending
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        @if($customer->Status == 0)
                            <form method="POST" action="{{ route('admin.customers.approve', $customer->Reg_id) }}" class="inline">
                                @csrf
                                <button class="text-emerald-600 hover:text-emerald-700 text-xs font-medium transition-colors">Approve</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.customers.delete', $customer->Reg_id) }}" class="inline" onsubmit="return confirm('Are you sure?');">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 text-xs font-medium transition-colors">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-stone-400 text-sm">No customers found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="px-6 py-4 border-t border-stone-100">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
