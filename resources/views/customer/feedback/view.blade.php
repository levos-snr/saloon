{{-- FILE PATH: resources/views/customer/feedback/view.blade.php --}}
@extends('layouts.app')
@section('title', 'My Feedback')
@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Feedback</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">My Feedback</h1>
    </div>
    <a href="{{ route('customer.feedback.create') }}"
       class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-700 text-white text-xs font-medium px-5 py-2.5 rounded-lg transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Feedback
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

@if($feedback->isEmpty())
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm px-8 py-20 text-center">
        <svg class="w-12 h-12 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        <p class="text-stone-400 text-sm mb-5">You haven't submitted any feedback yet.</p>
        <a href="{{ route('customer.feedback.create') }}"
           class="inline-block bg-stone-900 text-white text-xs px-5 py-2.5 rounded-lg hover:bg-stone-700 transition-colors">
            Share Your Experience
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($feedback as $fb)
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <p class="text-stone-700 text-sm leading-relaxed">{{ $fb->Feed_msg }}</p>
                    <p class="text-xs text-stone-400 mt-3">
                        {{ \Carbon\Carbon::parse($fb->Date)->format('d M Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    @if($fb->status == 0)
                        <span class="text-xs bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full">Under Review</span>
                    @else
                        <span class="text-xs bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full">Published</span>
                    @endif
                    <a href="{{ route('customer.feedback.edit', $fb->Feed_id) }}"
                       class="text-xs text-stone-400 hover:text-amber-600 transition-colors px-2">Edit</a>
                    <form method="POST" action="{{ route('customer.feedback.delete', $fb->Feed_id) }}"
                          onsubmit="return confirm('Delete this feedback?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-stone-400 hover:text-red-500 transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @if($feedback->hasPages())
    <div class="mt-6">{{ $feedback->links() }}</div>
    @endif
@endif
@endsection
