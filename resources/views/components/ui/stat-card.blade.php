@props([
    'label' => '',
    'value' => '',
    'icon' => null,
    'tone' => 'slate',
])

@php
    $tones = [
        'amber' => 'from-amber-50 to-amber-100/70 text-amber-700',
        'purple' => 'from-purple-50 to-purple-100/70 text-purple-700',
        'sky' => 'from-sky-50 to-sky-100/70 text-sky-700',
        'emerald' => 'from-emerald-50 to-emerald-100/70 text-emerald-700',
        'rose' => 'from-rose-50 to-rose-100/70 text-rose-700',
        'slate' => 'from-slate-100 to-slate-200/70 text-slate-700',
    ];
    $toneClass = $tones[$tone] ?? $tones['slate'];
@endphp

<div class="glass-panel p-5">
    <div class="flex items-start gap-4">
        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $toneClass }}">
            @if ($icon)
                {!! $icon !!}
            @endif
        </div>
        <div class="min-w-0">
            <p class="subtle-label mb-2">{{ $label }}</p>
            <p class="font-['Cormorant_Garamond'] text-3xl font-semibold leading-none text-slate-900 sm:text-4xl">{{ $value }}</p>
        </div>
    </div>
</div>
