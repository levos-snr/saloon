@extends('layouts.app')

@section('title', 'Login - Salon Management')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <p class="text-xs tracking-[0.3em] text-amber-600 uppercase mb-2">Welcome Back</p>
            <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Sign In</h1>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-8">
            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Email</label>
                    <input type="email"
                        id="email" name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Password</label>
                    <input type="password"
                        id="password" name="password"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('password') border-red-400 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-stone-900 hover:bg-stone-800 text-white py-3 rounded-lg text-sm font-medium tracking-wide transition-colors mt-2">
                    Sign In
                </button>
            </form>

            <p class="text-center text-sm text-stone-400 mt-6">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-amber-600 hover:text-amber-700 font-medium transition-colors">Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection
