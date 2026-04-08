{{-- FILE PATH: resources/views/customer/ar/index.blade.php --}}
@extends('layouts.app')
@section('title', 'AR Style Consultation')
@section('content')

{{-- ══════════════════════════════════════════════════════════
     HERO BANNER
══════════════════════════════════════════════════════════ --}}
<div class="relative bg-stone-900 rounded-2xl overflow-hidden mb-6 px-6 sm:px-8 py-10 sm:py-12">
    <div class="absolute -top-20 -right-20 w-72 sm:w-96 h-72 sm:h-96 bg-amber-600 opacity-10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-12 left-40 w-64 h-64 bg-amber-400 opacity-5 rounded-full blur-2xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 text-amber-400 text-xs tracking-widest uppercase border border-amber-700/60 bg-amber-900/40 px-3 py-1 rounded-full mb-3">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                AI-Powered
            </span>
            <h1 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl font-light text-white leading-tight mb-2">
                AR Style <em class="text-amber-400 not-italic font-normal">Consultation</em>
            </h1>
            <p class="text-stone-400 text-sm max-w-lg leading-relaxed">
                Upload your photo · Describe your goal · Get AI recommendations and a personalised style image tailored to <em class="text-stone-300">you</em>
            </p>
        </div>

        <div class="hidden sm:flex flex-col items-center gap-2 bg-white/5 border border-white/10 rounded-2xl px-5 py-4 flex-shrink-0 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-stone-300 text-xs">
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span>Upload</span>
                <span class="text-stone-600">→</span>
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span>Describe</span>
                <span class="text-stone-600">→</span>
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span>Generate</span>
            </div>
            <p class="text-stone-500 text-xs text-center mt-1">Gemini AI + Pollinations.AI</p>
            <p class="text-stone-600 text-[10px] text-center">Image matches <span class="text-amber-600/80">your</span> gender &amp; features</p>
        </div>
    </div>
</div>

{{-- Flash messages --}}
@if(session('success'))
<div class="mb-5 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-3 rounded-xl shadow-sm">
    <div class="w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center flex-shrink-0">
        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
    </div>
    <span>{{ session('success') }}</span>
</div>
@endif
@if(session('error'))
<div class="mb-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl shadow-sm">
    <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
    </div>
    <span>{{ session('error') }}</span>
</div>
@endif

{{-- ══════════════════════════════════════════════════════════
     MAIN GRID
══════════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 xl:gap-7">

    {{-- ══════════════════════════════
         LEFT — New Consultation Form
    ══════════════════════════════ --}}
    <div class="lg:col-span-1">
        <div class="glass-panel overflow-hidden lg:sticky lg:top-4">

            <div class="bg-gradient-to-br from-stone-900 to-stone-800 px-5 py-4 border-b border-stone-800">
                <h2 class="font-['Cormorant_Garamond'] text-2xl font-medium text-amber-300 mb-0.5">New Consultation</h2>
                <p class="text-stone-500 text-xs">AI analysis matched to your photo</p>
            </div>

            <form method="POST" action="{{ route('customer.ar.store') }}" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 space-y-1">
                    @foreach($errors->all() as $e)
                    <p class="text-red-600 text-xs flex items-start gap-1.5">
                        <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $e }}
                    </p>
                    @endforeach
                </div>
                @endif

                {{-- Your Photo --}}
                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-stone-500 mb-1">
                        Your Photo <span class="text-red-400">*</span>
                    </p>
                    <p class="text-xs text-stone-400 mb-2">
                        Clear front-facing photo — AI will match the style image to <strong class="text-stone-600">your</strong> gender and features.
                    </p>
                    <label for="beforeInput"
                           class="relative flex flex-col items-center justify-center gap-1 border-2 border-dashed border-stone-200 rounded-xl p-4 text-center hover:border-amber-400 hover:bg-amber-50/40 transition-all cursor-pointer group">
                        <input type="file" id="beforeInput" name="before_image" accept="image/*"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                               onchange="previewFile(this,'beforePreview','beforePlaceholder')">
                        <img id="beforePreview" src="" alt="" class="hidden w-24 h-24 object-cover rounded-xl ring-2 ring-amber-400 shadow-md mb-1">
                        <div id="beforePlaceholder" class="flex flex-col items-center gap-2">
                            <div class="w-11 h-11 rounded-xl bg-stone-100 group-hover:bg-amber-100 flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5 text-stone-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="text-xs font-medium text-stone-500">Click or drag to upload</p>
                            <p class="text-xs text-stone-300">JPG · PNG · WebP · Max 3 MB</p>
                        </div>
                    </label>
                    @error('before_image')
                    <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Inspiration Photo --}}
                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-stone-500 mb-1">
                        Inspiration Photo <span class="normal-case text-stone-300 tracking-normal font-normal">(optional)</span>
                    </p>
                    <label for="refInput"
                           class="relative flex items-center gap-3 border border-stone-200 rounded-xl p-3 hover:border-amber-300 hover:bg-amber-50/20 transition-all cursor-pointer group">
                        <input type="file" id="refInput" name="reference_image" accept="image/*"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                               onchange="previewFile(this,'refPreview','refPlaceholder')">
                        <div class="w-10 h-10 rounded-lg bg-stone-100 group-hover:bg-amber-50 flex items-center justify-center flex-shrink-0 overflow-hidden transition-colors">
                            <img id="refPreview" src="" alt="" class="hidden w-10 h-10 object-cover">
                            <div id="refPlaceholder">
                                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                        </div>
                        <span class="text-xs text-stone-400 group-hover:text-stone-600 transition-colors leading-relaxed">A style you love — AI factors it into recommendations</span>
                    </label>
                </div>

                {{-- Target Service --}}
                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-stone-500 mb-1">Target Service</p>
                    <select name="service_subcategory_id"
                            class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm bg-white text-stone-800 focus:border-amber-400 outline-none transition-colors focus:ring-2 focus:ring-amber-100">
                        <option value="">— Any / Not sure yet —</option>
                        @foreach($services as $svc)
                        <option value="{{ $svc->ser_cat_id }}" {{ old('service_subcategory_id') == $svc->ser_cat_id ? 'selected' : '' }}>
                            {{ $svc->ser_cat_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-stone-500 mb-1">Skin Tone <span class="normal-case text-stone-300 tracking-normal font-normal">(optional)</span></p>
                    <input type="text" name="skin_tone" value="{{ old('skin_tone') }}"
                           class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm bg-white text-stone-800 focus:border-amber-400 outline-none transition-colors focus:ring-2 focus:ring-amber-100"
                           placeholder="e.g. warm medium, fair, olive">
                </div>

                <div>
                    <label class="inline-flex items-center gap-2 text-xs text-stone-600 cursor-pointer">
                        <input type="checkbox" name="trending_style" value="1" {{ old('trending_style') ? 'checked' : '' }}
                               class="rounded border-stone-300 text-amber-600 focus:ring-amber-400">
                        Include trending styles in recommendations
                    </label>
                </div>

                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-stone-500 mb-1">Style Notes <span class="normal-case text-stone-300 tracking-normal font-normal">(optional)</span></p>
                    <textarea name="preferred_style_notes" rows="2"
                              class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none resize-none transition-colors focus:ring-2 focus:ring-amber-100"
                              placeholder="Anything specific you want AI to prioritize">{{ old('preferred_style_notes') }}</textarea>
                </div>

                {{-- Goal --}}
                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-stone-500 mb-1">
                        Describe Your Goal <span class="text-red-400">*</span>
                    </p>
                    <textarea name="prompt" rows="4" maxlength="500"
                              placeholder="e.g. I want to go from dark brown to warm honey-blonde balayage, keeping my length but adding soft layers for volume…"
                              class="w-full border border-stone-200 rounded-xl px-3 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none resize-none transition-colors focus:ring-2 focus:ring-amber-100">{{ old('prompt') }}</textarea>
                    <p class="text-xs text-stone-300 mt-1">Your photo helps AI analyse your current style precisely.</p>
                    @error('prompt')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-stone-900 to-stone-800 hover:from-stone-700 hover:to-stone-700 text-white text-sm font-medium py-3.5 rounded-xl transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg active:scale-[0.98]">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Submit for AI Consultation
                </button>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════
         RIGHT — Consultations List
    ══════════════════════════════ --}}
    <div class="lg:col-span-2 space-y-5">

        @if($consultations->isEmpty())
        <div class="glass-panel px-8 py-20 text-center">
            <div class="w-16 h-16 bg-gradient-to-br from-stone-100 to-stone-50 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-inner">
                <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <p class="font-['Cormorant_Garamond'] text-2xl text-stone-800 mb-2">No consultations yet</p>
            <p class="text-stone-400 text-sm">Upload your photo and describe your dream look to get started!</p>
        </div>

        @else
        @foreach($consultations as $c)
        @php
            $st = [
                'pending'    => ['label'=>'Pending',    'bg'=>'bg-amber-50',   'text'=>'text-amber-700',   'dot'=>'bg-amber-400',   'border'=>'border-amber-200'],
                'processing' => ['label'=>'Processing', 'bg'=>'bg-blue-50',    'text'=>'text-blue-700',    'dot'=>'bg-blue-400',    'border'=>'border-blue-200'],
                'completed'  => ['label'=>'Completed',  'bg'=>'bg-emerald-50', 'text'=>'text-emerald-700', 'dot'=>'bg-emerald-500', 'border'=>'border-emerald-200'],
                'failed'     => ['label'=>'Failed',     'bg'=>'bg-red-50',     'text'=>'text-red-600',     'dot'=>'bg-red-400',     'border'=>'border-red-200'],
            ][$c->status] ?? ['label'=>'Pending','bg'=>'bg-amber-50','text'=>'text-amber-700','dot'=>'bg-amber-400','border'=>'border-amber-200'];

            $isRealImage = $c->result_image_path && !str_ends_with($c->result_image_path, '.svg');

            $raw   = $c->ai_response ?? '';
            $raw   = preg_replace('/[\x{FEFF}\x{200B}-\x{200F}]/u', '', $raw);
            $raw   = preg_replace('/^[^\p{L}\p{N}\(\"\'\[]+/um', '', $raw);
            $lines = array_values(array_filter(
                array_map('trim', explode("\n", $raw)),
                fn($l) => mb_strlen($l) > 3
            ));
        @endphp

        <div class="glass-panel overflow-hidden hover:shadow-md transition-shadow">

            {{-- ── Card header ── --}}
            <div class="px-5 py-3.5 bg-gradient-to-r from-stone-50 to-white border-b border-stone-100 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border {{ $st['bg'] }} {{ $st['text'] }} {{ $st['border'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $st['dot'] }} {{ $c->status === 'processing' ? 'animate-pulse' : '' }}"></span>
                        {{ $st['label'] }}
                    </span>
                    @if($c->serviceSubcategory)
                    <span class="text-xs text-stone-500 bg-stone-100 px-2.5 py-1 rounded-full">
                        {{ $c->serviceSubcategory->ser_cat_name }}
                    </span>
                    @endif
                    @if($c->status === 'completed' && $isRealImage)
                    <span class="text-xs text-amber-600 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        Style image ready
                    </span>
                    @endif
                </div>
                <span class="text-xs text-stone-400">{{ $c->created_at->format('d M Y, H:i') }}</span>
            </div>

            {{-- ── Thumbnail + prompt + actions ── --}}
            <div class="p-5 border-b border-stone-50">
                <div class="flex flex-wrap sm:flex-nowrap gap-4">

                    {{-- Photos row --}}
                    <div class="flex gap-3 flex-shrink-0">
                        <div>
                            <p class="text-[10px] uppercase tracking-widest text-stone-400 mb-1.5 font-medium">Your Photo</p>
                            <img src="{{ $c->before_image_url }}" alt="Before"
                                 class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-xl border border-stone-100 shadow-sm">
                        </div>
                        @if($c->reference_image_path)
                        <div>
                            <p class="text-[10px] uppercase tracking-widest text-stone-400 mb-1.5 font-medium">Inspo</p>
                            <img src="{{ $c->reference_image_url }}" alt="Reference"
                                 class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-xl border border-stone-100 shadow-sm opacity-90">
                        </div>
                        @endif
                    </div>

                    {{-- Prompt + actions --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] uppercase tracking-widest text-stone-400 mb-1.5 font-medium">Your Request</p>
                        <p class="text-sm text-stone-700 leading-relaxed mb-3">{{ $c->prompt }}</p>

                        <div class="flex flex-wrap gap-2">
                            @if(in_array($c->status, ['pending','failed']))
                            <form method="POST" action="{{ route('customer.ar.generate', $c->Ar_id) }}">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition-all shadow-sm hover:shadow active:scale-[0.98]">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    {{ $c->status === 'failed' ? 'Retry Generation' : 'Generate Style Preview' }}
                                </button>
                            </form>
                            @endif

                            @if($c->status === 'processing')
                            <span class="inline-flex items-center gap-2 text-xs text-blue-700 bg-blue-50 border border-blue-200 px-4 py-2.5 rounded-lg">
                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Generating your consultation…
                            </span>
                            @endif

                            @if($c->status === 'completed')
                            <a href="{{ route('customer.ar.book', $c->Ar_id) }}"
                               class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-4 py-2.5 rounded-lg transition-colors active:scale-[0.98]">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Book This Style
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                @if($c->status === 'failed' && $c->error_message)
                <p class="mt-3 text-xs text-red-600 bg-red-50 border border-red-200 px-3 py-2 rounded-lg flex items-start gap-2">
                    <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $c->error_message }}
                </p>
                @endif
            </div>

            {{-- ══════════════════════════════
                 COMPLETED RESULT SECTION
            ══════════════════════════════ --}}
            @if($c->status === 'completed')
            <div class="p-5 space-y-5">

                {{-- Before / After comparison --}}
                @if($isRealImage && $c->result_image_url)
                <div class="space-y-3">
                    {{-- Comparison header --}}
                    <div class="flex items-center gap-2 mb-1">
                        <div class="h-px flex-1 bg-stone-100"></div>
                        <span class="text-xs font-semibold tracking-widest uppercase text-stone-400 px-2">Style Comparison</span>
                        <div class="h-px flex-1 bg-stone-100"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        {{-- Before --}}
                        <div class="space-y-2">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-stone-400"></span>
                                <p class="text-xs font-semibold text-stone-500 uppercase tracking-widest">Current</p>
                            </div>
                            <div class="relative rounded-xl overflow-hidden border border-stone-200 shadow-sm bg-stone-50">
                                <img src="{{ $c->before_image_url }}" alt="Your current photo"
                                     class="w-full aspect-square object-cover object-top">
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/40 to-transparent px-2 py-1.5">
                                    <p class="text-white text-[10px] font-medium">Your photo</p>
                                </div>
                            </div>
                        </div>

                        {{-- After / Style Inspiration --}}
                        <div class="space-y-2">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                <p class="text-xs font-semibold text-amber-600 uppercase tracking-widest">Style Inspiration</p>
                            </div>
                            <div class="relative rounded-xl overflow-hidden border-2 border-amber-300 shadow-lg bg-amber-50"
                                 style="box-shadow:0 6px 24px rgba(217,119,6,0.18);">
                                <img src="{{ $c->result_image_url }}" alt="AI style inspiration"
                                     class="w-full aspect-square object-cover object-top">
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-amber-900/60 to-transparent px-2 py-1.5">
                                    <p class="text-amber-100 text-[10px] font-medium flex items-center gap-1">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                        AI Generated
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Disclaimer --}}
                    <div class="flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            <span class="font-semibold">Style inspiration image</span> — AI analyses your photo to match gender and features, then generates a reference look. Your actual result will be personalised by your stylist.
                        </p>
                    </div>
                </div>

                @elseif($c->result_image_url)
                {{-- SVG fallback --}}
                <div class="rounded-xl overflow-hidden border border-amber-200 bg-amber-50">
                    <img src="{{ $c->result_image_url }}" alt="Consultation Card"
                         class="w-full" style="max-height:400px;object-fit:contain;">
                </div>
                @endif

                {{-- ── AI Recommendations ── --}}
                @if($c->ai_response && count($lines))
                <div class="rounded-2xl border border-amber-200 overflow-hidden">

                    {{-- Section header --}}
                    <div class="flex items-center gap-3 px-5 py-4 bg-gradient-to-r from-amber-50 to-white border-b border-amber-200">
                        <div class="w-9 h-9 bg-gradient-to-br from-amber-600 to-amber-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold uppercase tracking-widest text-amber-800">AI Stylist Recommendations</p>
                            <p class="text-xs text-stone-400 mt-0.5">Analysed from your photo and goal</p>
                        </div>
                        <span class="text-xs text-stone-400 bg-white border border-stone-200 px-3 py-1 rounded-full flex-shrink-0 shadow-sm">Gemini AI</span>
                    </div>

                    {{-- Recommendation items --}}
                    <div class="divide-y divide-amber-100/70">
                        @php $n = 1; @endphp
                        @foreach($lines as $line)
                        @php
                            $clean   = trim(preg_replace('/^[^\p{L}\p{N}\(\"\'\[]+/u', '', trim($line)));
                            $isNote  = str_contains(strtolower($clean), 'stylist note');
                            $display = trim(str_replace(['**Stylist note:**', '**Stylist note:', 'Stylist note:', '**'], '', $clean));
                        @endphp
                        @if(mb_strlen($display) > 4)
                            @if($isNote)
                            <div class="flex gap-3 px-5 py-4 bg-blue-50/50">
                                <div class="w-7 h-7 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-blue-700 uppercase tracking-wider mb-1">Stylist's Note</p>
                                    <p class="text-sm text-blue-900 leading-relaxed">{{ $display }}</p>
                                </div>
                            </div>
                            @else
                            <div class="flex gap-4 px-5 py-4 hover:bg-amber-50/30 transition-colors">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-amber-600 to-amber-500 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">{{ $n }}</div>
                                <p class="text-sm text-stone-700 leading-relaxed flex-1">{{ $display }}</p>
                            </div>
                            @php $n++; @endphp
                            @endif
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
            @endif
            {{-- end completed --}}

        </div>
        {{-- end consultation card --}}
        @endforeach

        @if($consultations->hasPages())
        <div class="mt-2">{{ $consultations->links() }}</div>
        @endif
        @endif

    </div>
    {{-- end right col --}}
</div>

<script>
function previewFile(input, previewId, placeholderId) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById(previewId);
        const ph  = document.getElementById(placeholderId);
        if (img) { img.src = e.target.result; img.classList.remove('hidden'); }
        if (ph)  { ph.classList.add('hidden'); }
    };
    reader.readAsDataURL(file);
}
</script>
@endsection
