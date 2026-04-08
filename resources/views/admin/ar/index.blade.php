{{-- FILE PATH: resources/views/admin/ar/index.blade.php --}}
@extends('layouts.app')
@section('title', 'AR Consultations')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="subtle-label mb-1">Admin · AI Tools</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-900">AR Consultations</h1>
    </div>

    {{-- Feature toggle --}}
    <form method="POST" action="{{ route('admin.ar.feature') }}" class="flex items-center gap-3">
        @csrf
        <input type="hidden" name="enabled" value="{{ $arFeatureEnabled ? '0' : '1' }}">
        <span class="text-xs text-stone-500">AR Feature:</span>
        <button type="submit"
                class="inline-flex items-center gap-2 text-xs font-medium px-4 py-2 rounded-xl border transition-colors
                    {{ $arFeatureEnabled
                        ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100'
                        : 'bg-red-50 border-red-200 text-red-600 hover:bg-red-100' }}">
            <span class="w-2 h-2 rounded-full {{ $arFeatureEnabled ? 'bg-emerald-500' : 'bg-red-400' }}"></span>
            {{ $arFeatureEnabled ? 'Enabled — click to disable' : 'Disabled — click to enable' }}
        </button>
    </form>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl flex items-center gap-3">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">{{ session('error') }}</div>
@endif

{{-- Stats bar --}}
@php
    $statusCounts = $consultations->groupBy('status')->map->count();
@endphp
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
    @foreach([
        ['label' => 'Pending',    'key' => 'pending',    'color' => 'text-amber-700',   'bg' => 'bg-amber-50'],
        ['label' => 'Processing', 'key' => 'processing', 'color' => 'text-sky-700',     'bg' => 'bg-sky-50'],
        ['label' => 'Completed',  'key' => 'completed',  'color' => 'text-emerald-700', 'bg' => 'bg-emerald-50'],
        ['label' => 'Failed',     'key' => 'failed',     'color' => 'text-red-600',     'bg' => 'bg-red-50'],
    ] as $s)
    <a href="{{ route('admin.ar.index', ['status' => $s['key']]) }}"
       class="glass-panel px-4 py-3 flex items-center justify-between hover:border-amber-200 transition-colors">
        <div>
            <p class="text-xs text-stone-400 uppercase tracking-widest">{{ $s['label'] }}</p>
            <p class="font-['Cormorant_Garamond'] text-3xl font-semibold {{ $s['color'] }} mt-0.5">
                {{ $statusCounts[$s['key']] ?? 0 }}
            </p>
        </div>
        <div class="w-8 h-8 rounded-lg {{ $s['bg'] }} flex items-center justify-center">
            <span class="w-2.5 h-2.5 rounded-full {{ str_replace('bg-','bg-',$s['bg']) }} opacity-70 border-2 border-current {{ $s['color'] }}"></span>
        </div>
    </a>
    @endforeach
</div>

{{-- Filter --}}
<form method="GET" class="flex gap-3 mb-6">
    <select name="status" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All Statuses</option>
        @foreach(['pending','processing','completed','failed'] as $st)
            <option value="{{ $st }}" {{ request('status')===$st?'selected':'' }}>{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-stone-900 text-white text-xs font-medium px-5 py-2 rounded-xl hover:bg-stone-700 transition-colors">Filter</button>
    @if(request('status'))
        <a href="{{ route('admin.ar.index') }}" class="text-sm text-stone-500 hover:text-stone-700 px-3 py-2">Clear</a>
    @endif
</form>

{{-- Table --}}
<div class="glass-panel overflow-hidden">
    @if($consultations->isEmpty())
        <div class="px-8 py-20 text-center">
            <p class="text-stone-400 text-sm">No consultations found.</p>
        </div>
    @else
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 bg-stone-50/60">
                    <th class="text-left px-5 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Customer</th>
                    <th class="text-left px-5 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Photos</th>
                    <th class="text-left px-5 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Service</th>
                    <th class="text-left px-5 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Staff</th>
                    <th class="text-left px-5 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Status</th>
                    <th class="text-left px-5 py-3.5 text-xs uppercase tracking-widest text-stone-400 font-medium">Date</th>
                    <th class="px-5 py-3.5 text-right text-xs uppercase tracking-widest text-stone-400 font-medium">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @foreach($consultations as $c)
                @php
                    $statusConfig = [
                        'pending'    => ['label'=>'Pending',    'cls'=>'bg-amber-50 text-amber-700'],
                        'processing' => ['label'=>'Processing', 'cls'=>'bg-sky-50 text-sky-700'],
                        'completed'  => ['label'=>'Completed',  'cls'=>'bg-emerald-50 text-emerald-700'],
                        'failed'     => ['label'=>'Failed',     'cls'=>'bg-red-50 text-red-600'],
                    ];
                    $sc = $statusConfig[$c->status] ?? $statusConfig['pending'];
                @endphp
                <tr class="hover:bg-amber-50/20 transition-colors">
                    <td class="px-5 py-4">
                        <p class="font-medium text-stone-800">{{ $c->customer->F_name ?? '—' }} {{ $c->customer->L_name ?? '' }}</p>
                        <p class="text-xs text-stone-400 mt-0.5 truncate max-w-xs">{{ Str::limit($c->prompt, 50) }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex gap-1.5">
                            <img src="{{ $c->before_image_url }}" alt=""
                                 class="w-10 h-10 object-cover rounded-lg border border-stone-100">
                            @if($c->reference_image_path)
                                <img src="{{ $c->reference_image_url }}" alt=""
                                     class="w-10 h-10 object-cover rounded-lg border border-stone-100 opacity-75">
                            @endif
                            @if($c->result_image_url && $c->status === 'completed')
                                <img src="{{ $c->result_image_url }}" alt="Result"
                                     class="w-10 h-10 object-cover rounded-lg border border-emerald-200"
                                     style="background:#fffbeb;">
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-4 text-stone-500 text-xs">{{ $c->serviceSubcategory->ser_cat_name ?? '—' }}</td>
                    <td class="px-5 py-4 text-stone-500 text-xs">
                        {{ $c->staff ? $c->staff->F_name . ' ' . $c->staff->L_name : '—' }}
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full {{ $sc['cls'] }}">
                            {{ $sc['label'] }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-stone-400 text-xs whitespace-nowrap">
                        {{ $c->created_at->format('d M Y') }}
                    </td>
                    <td class="px-5 py-4 text-right">
                        <form method="POST" action="{{ route('admin.ar.delete', $c->Ar_id) }}"
                              onsubmit="return confirm('Delete this AR consultation?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-stone-300 hover:text-red-500 transition-colors px-2 py-1">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @if($c->status === 'completed' && $c->ai_response)
                <tr class="bg-amber-50/30">
                    <td colspan="7" class="px-5 py-3">
                        <p class="text-xs text-stone-500 leading-relaxed">
                            <span class="font-medium text-amber-700">AI Response: </span>
                            {{ Str::limit($c->ai_response, 200) }}
                        </p>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
    @if($consultations->hasPages())
        <div class="px-6 py-4 border-t border-stone-100">{{ $consultations->links() }}</div>
    @endif
    @endif
</div>
@endsection
