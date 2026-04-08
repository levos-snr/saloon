<footer class="mt-16">
    <div class="shell-container pb-8">
        <div class="glass-panel-strong px-6 py-10 sm:px-10">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div>
                    <h5 class="font-['Cormorant_Garamond'] text-2xl text-slate-900 tracking-[0.2em]">SALON</h5>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">Luxury salon operations, calm customer experiences, and high-performing service teams on one platform.</p>
                </div>
                <div>
                    <h5 class="subtle-label mb-4">Quick Links</h5>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-sm text-slate-700 transition hover:text-slate-900">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-sm text-slate-700 transition hover:text-slate-900">About</a></li>
                        <li><a href="{{ route('login') }}" class="text-sm text-slate-700 transition hover:text-slate-900">Login</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="subtle-label mb-4">Contact</h5>
                    <address class="not-italic space-y-1 text-sm text-slate-600">
                        <p>info@salon.com</p>
                        <p>+1 234 567 8900</p>
                        <p>123 Beauty Street, Your City</p>
                    </address>
                </div>
            </div>
            <div class="mt-8 border-t border-white/70 pt-6 text-center">
                <p class="text-xs text-slate-500">&copy; {{ date('Y') }} Salon Management System. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>
