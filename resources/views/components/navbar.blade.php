@php
    $roleLinks = [
        0 => [
            ['route' => 'admin.home', 'label' => 'Dashboard'],
            ['route' => 'admin.ar.index', 'label' => 'AR'],
        ],
        1 => [
            ['route' => 'customer.home', 'label' => 'Dashboard'],
            ['route' => 'customer.ar.index', 'label' => 'AR'],
        ],
        2 => [
            ['route' => 'staff.home', 'label' => 'Dashboard'],
            ['route' => 'staff.ar.index', 'label' => 'AR'],
        ],
    ];
    $links = $roleLinks[session('role')] ?? [];
@endphp

<nav class="sticky top-0 z-30 border-b border-white/60 bg-white/55 backdrop-blur-xl dark:border-slate-700/70 dark:bg-slate-900/70" x-data="{ open: false }">
    <div class="shell-container">
        <div class="flex h-16 items-center justify-between">
            <a href="{{ route('home') }}" class="font-['Cormorant_Garamond'] text-2xl font-semibold tracking-[0.2em] text-slate-900 dark:text-slate-100">
                SALON
            </a>

            <div class="hidden items-center gap-2 md:flex">
                <button type="button" @click="$store.theme.toggle()" class="secondary-btn px-3 py-2">
                    <span x-text="$store.theme.mode === 'dark' ? 'Light' : 'Dark'"></span>
                </button>
                @if (session('user_id'))
                    <a href="{{ route((session('role') == 0 ? 'admin' : (session('role') == 1 ? 'customer' : 'staff')) . '.notifications.index') }}"
                       class="relative rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-white/80 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white">
                        Notifications
                        @if(($notificationUnreadCount ?? 0) > 0)
                            <span class="ml-1 inline-flex min-w-[18px] h-[18px] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] text-white">{{ $notificationUnreadCount }}</span>
                        @endif
                    </a>
                    @foreach ($links as $item)
                        <a href="{{ route($item['route']) }}" class="rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-white/80 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <span class="ml-2 rounded-full border border-white/70 bg-white/70 px-3 py-1 text-xs text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        {{ session('name') }} · {{ session('role_name') }}
                    </span>
                    <a href="{{ route('logout') }}" class="primary-btn ml-2 px-4 py-2">Logout</a>
                @else
                    <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-white/80 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white">About</a>
                    <a href="{{ route('login') }}" class="secondary-btn px-4 py-2">Login</a>
                    <a href="{{ route('register') }}" class="primary-btn px-4 py-2">Register</a>
                @endif
            </div>

            <button @click="open = !open" class="rounded-lg p-2 text-slate-600 transition hover:bg-white/80 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-white md:hidden" aria-label="Toggle menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div x-show="open" x-transition class="space-y-2 border-t border-white/70 pb-4 pt-4 dark:border-slate-700 md:hidden">
            <button type="button" @click="$store.theme.toggle()" class="secondary-btn w-full justify-center px-3 py-2">
                <span x-text="$store.theme.mode === 'dark' ? 'Switch to Light' : 'Switch to Dark'"></span>
            </button>
            @if (session('user_id'))
                <p class="rounded-lg bg-white/60 px-3 py-2 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ session('name') }} · {{ session('role_name') }}</p>
                <a href="{{ route((session('role') == 0 ? 'admin' : (session('role') == 1 ? 'customer' : 'staff')) . '.notifications.index') }}"
                   class="block rounded-lg bg-white/40 px-3 py-2 text-sm text-slate-700 transition hover:bg-white/80 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Notifications @if(($notificationUnreadCount ?? 0) > 0) ({{ $notificationUnreadCount }}) @endif
                </a>
                @foreach ($links as $item)
                    <a href="{{ route($item['route']) }}" class="block rounded-lg bg-white/40 px-3 py-2 text-sm text-slate-700 transition hover:bg-white/80 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('logout') }}" class="block rounded-lg bg-slate-900 px-3 py-2 text-sm text-white">Logout</a>
            @else
                <a href="{{ route('about') }}" class="block rounded-lg bg-white/40 px-3 py-2 text-sm text-slate-700 transition hover:bg-white/80 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">About</a>
                <a href="{{ route('login') }}" class="block rounded-lg bg-white/40 px-3 py-2 text-sm text-slate-700 transition hover:bg-white/80 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">Login</a>
                <a href="{{ route('register') }}" class="block rounded-lg bg-slate-900 px-3 py-2 text-sm text-white">Register</a>
            @endif
        </div>
    </div>
</nav>
