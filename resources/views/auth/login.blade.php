@extends('layouts.app')

@section('title', 'Login - Salon Management')

@section('content')
<div class="mx-auto flex min-h-[60vh] max-w-5xl items-center justify-center">
    <div class="grid w-full gap-6 lg:grid-cols-2">
        <section class="glass-panel p-8 sm:p-10">
            <p class="subtle-label mb-3">Welcome back</p>
            <h1 class="font-['Cormorant_Garamond'] text-5xl font-semibold text-slate-900">Sign In</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                Access your dashboard to manage appointments, teams, services, and client experiences.
            </p>
            <ul class="mt-6 space-y-2 text-sm text-slate-600">
                <li>- Role-based access and actions</li>
                <li>- Responsive admin, staff, and customer panels</li>
                <li>- Fast booking and billing workflows</li>
            </ul>
        </section>

        <div class="glass-panel-strong p-8">
            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="subtle-label mb-2 block">Email</label>
                    <input type="email"
                        id="email" name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="subtle-label mb-2 block">Password</label>
                    <input type="password"
                        id="password" name="password"
                        required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('password') border-red-400 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="primary-btn mt-2 w-full">
                    Sign In
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-slate-900 hover:underline">Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection
