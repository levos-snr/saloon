@extends('layouts.app')
@section('title', 'Before & After Gallery')
@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <p class="subtle-label mb-1">My Transformations</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Before & After Gallery</h1>
    </div>
    <a href="{{ route('customer.profile.view') }}" class="secondary-btn text-xs px-4 py-2">Back to Profile</a>
</div>

@if($gallery->isEmpty())
    <div class="glass-panel p-12 text-center text-stone-500">No transformations added yet.</div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($gallery as $entry)
            <article class="glass-panel p-5">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-xs text-stone-400 mb-2">Before</p>
                        <img src="{{ $entry->before_image_url }}" class="w-full h-52 object-cover rounded-xl border border-stone-200" alt="Before">
                    </div>
                    <div>
                        <p class="text-xs text-stone-400 mb-2">After</p>
                        <img src="{{ $entry->after_image_url }}" class="w-full h-52 object-cover rounded-xl border border-stone-200" alt="After">
                    </div>
                </div>
                <div class="mt-4 text-sm text-stone-600">
                    <p><strong>Service:</strong> {{ $entry->serviceSubcategory->ser_cat_name ?? 'General' }}</p>
                    <p><strong>Stylist:</strong> {{ $entry->staff->F_name ?? 'N/A' }} {{ $entry->staff->L_name ?? '' }}</p>
                    <p><strong>Date:</strong> {{ optional($entry->captured_at)->format('d M Y') ?? $entry->created_at->format('d M Y') }}</p>
                    @if($entry->notes)<p class="mt-2">{{ $entry->notes }}</p>@endif
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $gallery->links() }}</div>
@endif
@endsection
