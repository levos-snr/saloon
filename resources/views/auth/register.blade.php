@extends('layouts.app')

@section('title', 'Register - Salon Management')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <p class="text-xs tracking-[0.3em] text-amber-600 uppercase mb-2">Join Us</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Create Account</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-8">
        <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="fname" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">First Name</label>
                    <input type="text" id="fname" name="fname" value="{{ old('fname') }}" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('fname') border-red-400 @enderror">
                    @error('fname') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="lname" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Last Name</label>
                    <input type="text" id="lname" name="lname" value="{{ old('lname') }}" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('lname') border-red-400 @enderror">
                    @error('lname') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="email" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('email') border-red-400 @enderror">
                @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('password') border-red-400 @enderror">
                    @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="mobile" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Mobile</label>
                    <input type="text" id="mobile" name="mobile" value="{{ old('mobile') }}" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('mobile') border-red-400 @enderror">
                    @error('mobile') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="gender" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">Gender</label>
                    <select id="gender" name="gender" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('gender') border-red-400 @enderror">
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    @error('gender') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="house_name" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">House Name</label>
                <input type="text" id="house_name" name="house_name" value="{{ old('house_name') }}" required
                    class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('house_name') border-red-400 @enderror">
                @error('house_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="city" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">City</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('city') border-red-400 @enderror">
                    @error('city') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="district" class="block text-xs font-medium uppercase tracking-widest text-stone-500 mb-2">District</label>
                    <select id="district" name="district" required
                        class="w-full px-4 py-3 rounded-lg border border-stone-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-100 outline-none text-sm transition-colors @error('district') border-red-400 @enderror">
                        <option value="">Select District</option>
                        @foreach($districts as $dist)
                            <option value="{{ $dist->Dis_id }}" {{ old('district') == $dist->Dis_id ? 'selected' : '' }}>{{ $dist->Dis_name }}</option>
                        @endforeach
                    </select>
                    @error('district') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="w-full bg-stone-900 hover:bg-stone-800 text-white py-3 rounded-lg text-sm font-medium tracking-wide transition-colors mt-2">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-stone-400 mt-6">
            Already have an account?
            <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 font-medium transition-colors">Login here</a>
        </p>
    </div>
</div>
@endsection
