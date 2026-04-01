{{-- FILE PATH: resources/views/admin/staff/add.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Staff Member')
@section('content')

<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.staff.view') }}" class="text-stone-400 hover:text-stone-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin › Staff</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Add Staff Member</h1>
    </div>
</div>

<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-6">
        @csrf

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        {{-- Personal --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Personal Information</h3>
            </div>
            <div class="px-8 py-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">First Name</label>
                        <input type="text" name="fname" value="{{ old('fname') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('fname')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Last Name</label>
                        <input type="text" name="lname" value="{{ old('lname') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('lname')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Mobile</label>
                        <input type="text" name="mobile" value="{{ old('mobile') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('mobile')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Password</label>
                        <input type="password" name="password"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Gender</label>
                        <select name="gender" class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:border-amber-400 outline-none">
                            <option value="">— Select —</option>
                            <option value="Male" {{ old('gender')=='Male'?'selected':'' }}>Male</option>
                            <option value="Female" {{ old('gender')=='Female'?'selected':'' }}>Female</option>
                        </select>
                        @error('gender')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">House / Street Name</label>
                        <input type="text" name="house_name" value="{{ old('house_name') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('house_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">City</label>
                        <input type="text" name="city" value="{{ old('city') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">District</label>
                        <select name="district" class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:border-amber-400 outline-none">
                            <option value="">— Select —</option>
                            @foreach($districts as $d)
                            <option value="{{ $d->Dis_id }}" {{ old('district')==$d->Dis_id?'selected':'' }}>{{ $d->Dis_name }}</option>
                            @endforeach
                        </select>
                        @error('district')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Professional --}}
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-stone-100">
                <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Professional Details</h3>
            </div>
            <div class="px-8 py-6 space-y-5">
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Specialisation Category</label>
                    <select name="category" class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:border-amber-400 outline-none">
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->Cat_id }}" {{ old('category')==$cat->Cat_id?'selected':'' }}>{{ $cat->Cat_name }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Qualification</label>
                        <input type="text" name="qualification" value="{{ old('qualification') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('qualification')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">University / Institution</label>
                        <input type="text" name="university" value="{{ old('university') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('university')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Year of Passing</label>
                        <input type="number" name="year_of_pass" value="{{ old('year_of_pass') }}" min="1990" max="{{ date('Y') }}"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('year_of_pass')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Experience</label>
                        <input type="text" name="experience" value="{{ old('experience') }}" placeholder="e.g. 3 years"
                               class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:border-amber-400 outline-none transition-colors">
                        @error('experience')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium px-7 py-2.5 rounded-xl transition-colors">
                Add Staff Member
            </button>
            <a href="{{ route('admin.staff.view') }}" class="text-sm text-stone-500 hover:text-stone-700">Cancel</a>
        </div>
    </form>
</div>
@endsection
