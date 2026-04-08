{{-- FILE PATH: resources/views/customer/profile/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Profile')
@section('content')

<div class="mb-8">
    <p class="subtle-label mb-1">Account</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Edit Profile</h1>
</div>

<div class="max-w-2xl">
    <div class="glass-panel overflow-hidden">
        <div class="px-8 py-5 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Update Information</h3>
        </div>

        <form method="POST" action="{{ route('customer.profile.update') }}" class="px-8 py-6 space-y-5">
            @csrf @method('PUT')

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">First Name</label>
                    <input type="text" name="fname" value="{{ old('fname', $user->F_name) }}"
                           class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 focus:ring-0 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Last Name</label>
                    <input type="text" name="lname" value="{{ old('lname', $user->L_name) }}"
                           class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 focus:ring-0 outline-none transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Mobile Number</label>
                <input type="text" name="mobile" value="{{ old('mobile', $user->Mobile) }}"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 focus:ring-0 outline-none transition-colors">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Date of Birth</label>
                <input type="date" name="dob" value="{{ old('dob', optional($user->DOB)->format('Y-m-d')) }}"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 focus:ring-0 outline-none transition-colors">
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit"
                        class="bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                    Save Changes
                </button>
                <a href="{{ route('customer.profile.view') }}"
                   class="text-sm text-stone-500 hover:text-stone-700 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
