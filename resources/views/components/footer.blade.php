<footer class="bg-stone-900 text-stone-300 mt-auto">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <h5 class="font-['Cormorant_Garamond'] text-xl text-amber-300 mb-3 tracking-widest">SALON</h5>
                <p class="text-sm text-stone-400 leading-relaxed">Your trusted destination for professional beauty services and premium products.</p>
            </div>
            <div>
                <h5 class="text-xs font-medium uppercase tracking-widest text-stone-500 mb-4">Quick Links</h5>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-sm text-stone-400 hover:text-amber-300 transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-sm text-stone-400 hover:text-amber-300 transition-colors">About</a></li>
                    <li><a href="{{ route('login') }}" class="text-sm text-stone-400 hover:text-amber-300 transition-colors">Login</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-xs font-medium uppercase tracking-widest text-stone-500 mb-4">Contact</h5>
                <address class="not-italic text-sm text-stone-400 space-y-1">
                    <p>info@salon.com</p>
                    <p>+1 234 567 8900</p>
                    <p>123 Beauty Street, Your City</p>
                </address>
            </div>
        </div>
        <div class="border-t border-stone-800 mt-10 pt-6 text-center">
            <p class="text-xs text-stone-600">&copy; {{ date('Y') }} Salon Management System. All rights reserved.</p>
        </div>
    </div>
</footer>
