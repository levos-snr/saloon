{{-- FILE PATH: resources/views/staff/password/change.blade.php --}}
@extends('layouts.app')
@section('title', 'Change Password')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Security</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Change Password</h1>
</div>

<div class="max-w-md">
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-8 py-5 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Update Password</h3>
            <p class="text-xs text-stone-400 mt-1">Choose a strong password you haven't used before.</p>
        </div>

        <form method="POST" action="{{ route('staff.password.update') }}" class="px-8 py-6 space-y-5">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Current Password</label>
                <input type="password" name="old_password"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors">
                @error('old_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">New Password</label>
                <input type="password" name="password"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Confirm New Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors">
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit"
                        class="bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                    Update Password
                </button>
                <a href="{{ route('staff.profile.view') }}"
                   class="text-sm text-stone-500 hover:text-stone-700 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
