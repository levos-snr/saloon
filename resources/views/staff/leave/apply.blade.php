{{-- FILE PATH: resources/views/staff/leave/apply.blade.php --}}
@extends('layouts.app')
@section('title', 'Apply for Leave')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Leaves</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Apply for Leave</h1>
</div>

<div class="max-w-lg">
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-8 py-5 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Leave Request</h3>
            <p class="text-xs text-stone-400 mt-1">Your request will be reviewed by the admin.</p>
        </div>

        <form method="POST" action="{{ route('staff.leave.store') }}" class="px-8 py-6 space-y-5">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Leave Date</label>
                <input type="date" name="date" value="{{ old('date') }}"
                       min="{{ now()->addDay()->format('Y-m-d') }}"
                       class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors">
                @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Reason</label>
                <textarea name="reason" rows="4" maxlength="70"
                          placeholder="Briefly describe the reason for your leave..."
                          class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors resize-none">{{ old('reason') }}</textarea>
                <p class="text-xs text-stone-400 mt-1 text-right">Max 70 characters</p>
                @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit"
                        class="bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                    Submit Request
                </button>
                <a href="{{ route('staff.leaves.view') }}"
                   class="text-sm text-stone-500 hover:text-stone-700 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
