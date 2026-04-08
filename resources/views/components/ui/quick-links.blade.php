@props([
    'title' => 'Quick Links',
    'links' => [],
])

<div class="glass-panel overflow-hidden">
    <div class="border-b border-white/60 px-6 py-4">
        <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-slate-900">{{ $title }}</h3>
    </div>
    <div class="grid grid-cols-1 gap-px bg-white/50 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" class="group bg-white/70 px-5 py-4 transition hover:bg-white">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl {{ $link['icon_bg'] ?? 'bg-slate-100 text-slate-700' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $link['icon'] }}"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-800 group-hover:text-slate-900">{{ $link['label'] }}</p>
                @if (!empty($link['desc']))
                    <p class="mt-1 text-xs text-slate-500">{{ $link['desc'] }}</p>
                @endif
            </a>
        @endforeach
    </div>
</div>
