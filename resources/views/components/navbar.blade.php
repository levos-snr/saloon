<nav class="bg-stone-900 text-stone-100 shadow-lg" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="font-['Cormorant_Garamond'] text-2xl font-semibold tracking-widest text-amber-300 hover:text-amber-200 transition-colors">
                SALON
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-6">
                @if (session('user_id'))
                    <span class="text-stone-400 text-sm">{{ session('name') }}
                        <span class="ml-1 text-xs bg-amber-700/40 text-amber-300 px-2 py-0.5 rounded-full">{{ session('role_name') }}</span>
                    </span>

                    @if (session('role') == 0)
                        <a href="{{ route('admin.home') }}" class="text-sm hover:text-amber-300 transition-colors">Dashboard</a>
                    @elseif (session('role') == 1)
                        <a href="{{ route('customer.home') }}" class="text-sm hover:text-amber-300 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('staff.home') }}" class="text-sm hover:text-amber-300 transition-colors">Dashboard</a>
                    @endif

                    <a href="{{ route('logout') }}" class="text-sm bg-stone-700 hover:bg-stone-600 px-4 py-1.5 rounded-md transition-colors">Logout</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm hover:text-amber-300 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="text-sm bg-amber-600 hover:bg-amber-500 text-white px-4 py-1.5 rounded-md transition-colors">Register</a>
                @endif
            </div>

            <!-- Mobile menu button -->
            <button @click="open = !open" class="md:hidden p-2 rounded text-stone-400 hover:text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Nav -->
        <div x-show="open" x-transition class="md:hidden pb-4 border-t border-stone-700 mt-2 pt-4 space-y-2">
            @if (session('user_id'))
                <p class="text-stone-400 text-sm px-2">{{ session('name') }} — {{ session('role_name') }}</p>
                @if (session('role') == 0)
                    <a href="{{ route('admin.home') }}" class="block px-2 py-1.5 text-sm hover:text-amber-300 transition-colors">Dashboard</a>
                @elseif (session('role') == 1)
                    <a href="{{ route('customer.home') }}" class="block px-2 py-1.5 text-sm hover:text-amber-300 transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('staff.home') }}" class="block px-2 py-1.5 text-sm hover:text-amber-300 transition-colors">Dashboard</a>
                @endif
                <a href="{{ route('logout') }}" class="block px-2 py-1.5 text-sm hover:text-amber-300 transition-colors">Logout</a>
            @else
                <a href="{{ route('login') }}" class="block px-2 py-1.5 text-sm hover:text-amber-300 transition-colors">Login</a>
                <a href="{{ route('register') }}" class="block px-2 py-1.5 text-sm hover:text-amber-300 transition-colors">Register</a>
            @endif
        </div>
    </div>
</nav>
