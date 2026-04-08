{{-- FILE PATH: resources/views/staff/ar/index.blade.php --}}
@extends('layouts.app')
@section('title', 'AR Consultation Queue')
@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <p class="subtle-label mb-1">Staff · AI Tools</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold text-stone-900">AR Consultation Queue</h1>
        <p class="text-sm text-stone-400 mt-1">Review and process pending customer style consultations.</p>
    </div>
    <div class="hidden sm:flex items-center gap-2 text-xs text-stone-400">
        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
        {{ $consultations->total() }} pending
    </div>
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

@if($consultations->isEmpty())
    <div class="glass-panel px-8 py-24 text-center">
        <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-stone-800 font-medium mb-1">All clear!</p>
        <p class="text-stone-400 text-sm">No pending AR consultations in the queue.</p>
    </div>
@else
    <div class="space-y-5">
        @foreach($consultations as $c)
        <div class="glass-panel overflow-hidden">

            {{-- Header --}}
            <div class="px-6 py-4 bg-stone-50/60 border-b border-stone-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                        <span class="font-['Cormorant_Garamond'] text-sm font-semibold text-amber-700">
                            {{ strtoupper(substr($c->customer->F_name ?? '?', 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-stone-800">
                            {{ $c->customer->F_name ?? '—' }} {{ $c->customer->L_name ?? '' }}
                        </p>
                        <p class="text-xs text-stone-400">Submitted {{ $c->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if($c->serviceSubcategory)
                        <span class="text-xs bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full border border-amber-100">
                            {{ $c->serviceSubcategory->ser_cat_name }}
                        </span>
                    @endif
                    @if($c->status === 'processing')
                        <span class="text-xs bg-sky-50 text-sky-600 px-2.5 py-1 rounded-full flex items-center gap-1.5">
                            <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Processing
                        </span>
                    @else
                        <span class="text-xs bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full">Pending</span>
                    @endif
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    {{-- Images --}}
                    <div>
                        <p class="text-xs uppercase tracking-widest text-stone-400 mb-3">Customer Photos</p>
                        <div class="flex gap-3">
                            <div>
                                <p class="text-xs text-stone-400 mb-1.5">Before</p>
                                <img src="{{ $c->before_image_url }}" alt="Before"
                                     class="w-28 h-28 object-cover rounded-xl border border-stone-100 shadow-sm">
                            </div>
                            @if($c->reference_image_path)
                            <div>
                                <p class="text-xs text-stone-400 mb-1.5">Reference</p>
                                <img src="{{ $c->reference_image_url }}" alt="Reference"
                                     class="w-28 h-28 object-cover rounded-xl border border-stone-100 shadow-sm">
                            </div>
                            @endif
                        </div>

                        <div class="mt-4 bg-stone-50 rounded-xl p-4">
                            <p class="text-xs uppercase tracking-widest text-stone-400 mb-1.5">Customer's Request</p>
                            <p class="text-sm text-stone-700 leading-relaxed">{{ $c->prompt }}</p>
                        </div>
                    </div>

                    {{-- Process form --}}
                    <div>
                        <p class="text-xs uppercase tracking-widest text-stone-400 mb-3">Process Consultation</p>
                        <form method="POST" action="{{ route('staff.ar.process', $c->Ar_id) }}"
                              enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-xs text-stone-500 mb-1.5">
                                    Staff Notes
                                    <span class="text-stone-300">(optional — appended to AI result)</span>
                                </label>
                                <textarea name="staff_notes" rows="3" maxlength="500"
                                          placeholder="Add any personal recommendations or observations…"
                                          class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none resize-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs text-stone-500 mb-1.5">
                                    Custom Result Image
                                    <span class="text-stone-300">(optional — overrides AI banner)</span>
                                </label>
                                <input type="file" name="result_image" accept="image/*"
                                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-xs text-stone-600 focus:border-amber-400 outline-none transition-colors
                                              file:mr-3 file:border-0 file:bg-stone-100 file:text-xs file:text-stone-600 file:rounded-lg file:px-3 file:py-1 file:cursor-pointer">
                            </div>

                            <button type="submit"
                                    class="w-full bg-amber-600 hover:bg-amber-500 text-white text-sm font-medium py-2.5 rounded-xl transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Process with AI
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($consultations->hasPages())
        <div class="mt-6">{{ $consultations->links() }}</div>
    @endif
@endif
@endsection
