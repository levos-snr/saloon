@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
    'right' => null,
])

<div class="mb-6 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-start sm:justify-between">
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="subtle-label mb-2">{{ $eyebrow }}</p>
        @endif
        <h1 class="section-title text-balance">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($right)
        <div class="flex items-center gap-2 self-start">
            {!! $right !!}
        </div>
    @endif
</div>
