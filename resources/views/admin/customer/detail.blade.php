{{-- FILE PATH: resources/views/admin/customer/detail.blade.php --}}
@extends('layouts.app')
@section('title', 'Customer Detail')
@section('content')

<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.customers.view') }}" class="text-stone-400 hover:text-stone-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin › Customers</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">{{ $customer->F_name }} {{ $customer->L_name }}</h1>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Profile Card --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 text-center">
            <div class="w-20 h-20 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4 ring-4 ring-amber-50">
                <span class="font-['Cormorant_Garamond'] text-3xl font-semibold text-amber-700">
                    {{ strtoupper(substr($customer->F_name, 0, 1)) }}
                </span>
            </div>
            <h2 class="font-['Cormorant_Garamond'] text-2xl font-semibold">{{ $customer->F_name }} {{ $customer->L_name }}</h2>
            <p class="text-xs text-stone-400 mt-1">Customer #{{ $customer->Reg_id }}</p>
            <div class="mt-3">
                @if($customer->Status)
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-red-50 text-red-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>Inactive
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 text-center">
                <p class="font-['Cormorant_Garamond'] text-3xl font-semibold text-amber-700">{{ $appointmentCount }}</p>
                <p class="text-xs text-stone-400 mt-1">Appointments</p>
            </div>
            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 text-center">
                <p class="font-['Cormorant_Garamond'] text-2xl font-semibold text-emerald-700">₹{{ number_format($totalSpent) }}</p>
                <p class="text-xs text-stone-400 mt-1">Total Spent</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 space-y-2">
            <form method="POST" action="{{ route('admin.customers.toggle', $customer->Reg_id) }}">
                @csrf
                <button class="w-full text-sm font-medium py-2.5 rounded-xl border transition-colors
                    {{ $customer->Status
                        ? 'border-red-200 text-red-600 hover:bg-red-50'
                        : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                    {{ $customer->Status ? 'Deactivate Account' : 'Activate Account' }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.customers.delete', $customer->Reg_id) }}"
                  onsubmit="return confirm('Permanently delete this customer and all their data?')">
                @csrf @method('DELETE')
                <button class="w-full text-sm font-medium py-2.5 rounded-xl border border-stone-200 text-stone-500 hover:bg-stone-50 transition-colors">
                    Delete Account
                </button>
            </form>
        </div>
    </div>

    {{-- Details --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Personal Information</h3>
            </div>
            <div class="divide-y divide-stone-50">
                @foreach([
                    ['label' => 'Full Name',  'value' => $customer->F_name . ' ' . $customer->L_name],
                    ['label' => 'Email',      'value' => $customer->Email],
                    ['label' => 'Mobile',     'value' => $customer->Mobile],
                    ['label' => 'Gender',     'value' => $customer->Gender],
                    ['label' => 'Address',    'value' => $customer->House_name . ', ' . $customer->City],
                    ['label' => 'District',   'value' => $customer->district->Dis_name ?? '—'],
                ] as $field)
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-xs uppercase tracking-widest text-stone-400">{{ $field['label'] }}</span>
                    <span class="text-sm text-stone-800 font-medium">{{ $field['value'] ?? '—' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Appointments --}}
        @if($customer->appointments->count())
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Recent Appointments</h3>
            </div>
            <div class="divide-y divide-stone-50">
                @foreach($customer->appointments->take(5) as $appt)
                @php $statusMap = [1=>'Pending',2=>'Confirmed',3=>'Completed',4=>'Cancelled',5=>'No Show']; @endphp
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-stone-800">{{ $appt->serviceSubcategory->ser_cat_name ?? '—' }}</p>
                        <p class="text-xs text-stone-400 mt-0.5">{{ \Carbon\Carbon::parse($appt->Date)->format('d M Y') }}</p>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-stone-100 text-stone-600">
                        {{ $statusMap[$appt->Status] ?? '—' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
