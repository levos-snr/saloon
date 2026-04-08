@extends('layouts.app')

@section('title', 'Register - Salon Management')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-8 text-center">
        <p class="subtle-label mb-2">Join Us</p>
        <h1 class="font-['Cormorant_Garamond'] text-5xl font-semibold text-slate-900">Create Account</h1>
    </div>

    <div class="glass-panel-strong p-8">
        <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="fname" class="subtle-label mb-2 block">First Name</label>
                    <input type="text" id="fname" name="fname" value="{{ old('fname') }}" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('fname') border-red-400 @enderror">
                    @error('fname') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="lname" class="subtle-label mb-2 block">Last Name</label>
                    <input type="text" id="lname" name="lname" value="{{ old('lname') }}" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('lname') border-red-400 @enderror">
                    @error('lname') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="email" class="subtle-label mb-2 block">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('email') border-red-400 @enderror">
                @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="subtle-label mb-2 block">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('password') border-red-400 @enderror">
                    @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="subtle-label mb-2 block">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="mobile" class="subtle-label mb-2 block">Mobile</label>
                    <input type="text" id="mobile" name="mobile" value="{{ old('mobile') }}" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('mobile') border-red-400 @enderror">
                    @error('mobile') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="gender" class="subtle-label mb-2 block">Gender</label>
                    <select id="gender" name="gender" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('gender') border-red-400 @enderror">
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    @error('gender') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="dob" class="subtle-label mb-2 block">Date of Birth (optional)</label>
                <input type="date" id="dob" name="dob" value="{{ old('dob') }}"
                    class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('dob') border-red-400 @enderror">
                @error('dob') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="house_name" class="subtle-label mb-2 block">House Name</label>
                <input type="text" id="house_name" name="house_name" value="{{ old('house_name') }}" required
                    class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('house_name') border-red-400 @enderror">
                @error('house_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="city" class="subtle-label mb-2 block">City</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('city') border-red-400 @enderror">
                    @error('city') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="district" class="subtle-label mb-2 block">County</label>
                    <select id="district" name="district" required
                        class="w-full rounded-xl border border-white/70 bg-white/70 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200 @error('district') border-red-400 @enderror">
                        <option value="">Select County</option>
                        @foreach($districts as $dist)
                            <option value="{{ $dist->Dis_id }}" {{ old('district') == $dist->Dis_id ? 'selected' : '' }}>{{ $dist->Dis_name }}</option>
                        @endforeach
                    </select>
                    @error('district') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="primary-btn mt-2 w-full">
                Create Account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-slate-900 hover:underline">Login here</a>
        </p>
    </div>
</div>
@endsection
