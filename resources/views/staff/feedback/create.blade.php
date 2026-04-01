{{-- FILE PATH: resources/views/staff/feedback/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Share Feedback')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Feedback</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Share Your Feedback</h1>
</div>

<div class="max-w-xl">
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-8 py-5 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">New Feedback</h3>
            <p class="text-xs text-stone-400 mt-1">Your feedback helps management improve working conditions.</p>
        </div>

        <form method="POST" action="{{ route('staff.feedback.store') }}" class="px-8 py-6 space-y-5">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Message</label>
                <textarea name="message" rows="4" maxlength="100"
                          placeholder="Write your feedback here..."
                          class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors resize-none">{{ old('message') }}</textarea>
                <p class="text-xs text-stone-400 mt-1 text-right">Max 100 characters</p>
                @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit"
                        class="bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                    Submit Feedback
                </button>
                <a href="{{ route('staff.feedback.view') }}"
                   class="text-sm text-stone-500 hover:text-stone-700 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
