{{-- FILE PATH: resources/views/admin/feedback/view.blade.php --}}
@extends('layouts.app')
@section('title', 'Feedback')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Admin</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Feedback</h1>
</div>

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">{{ session('success') }}</div>
@endif

<form method="GET" class="flex gap-3 mb-6">
    <select name="status" class="border border-stone-200 rounded-xl px-4 py-2 text-sm bg-white focus:border-amber-400 outline-none">
        <option value="">All</option>
        <option value="0" {{ request('status')==='0'?'selected':'' }}>Under Review</option>
        <option value="1" {{ request('status')==='1'?'selected':'' }}>Published</option>
    </select>
    <button type="submit" class="bg-stone-900 text-white text-xs font-medium px-5 py-2 rounded-xl hover:bg-stone-700 transition-colors">Filter</button>
    @if(request()->has('status'))
    <a href="{{ route('admin.feedback.view') }}" class="text-sm text-stone-500 hover:text-stone-700 px-3 py-2">Clear</a>
    @endif
</form>

@if($feedback->isEmpty())
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm px-8 py-20 text-center">
        <p class="text-stone-400 text-sm">No feedback found.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($feedback as $fb)
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-4 flex-1 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-stone-100 flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-semibold text-stone-600">
                            {{ strtoupper(substr($fb->user->F_name ?? 'U', 0, 1)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <p class="text-sm font-medium text-stone-800">
                                {{ $fb->user->F_name ?? '—' }} {{ $fb->user->L_name ?? '' }}
                            </p>
                            <span class="text-xs text-stone-400">·</span>
                            <p class="text-xs text-stone-400">{{ \Carbon\Carbon::parse($fb->Date)->format('d M Y') }}</p>
                        </div>
                        <p class="text-sm text-stone-600 leading-relaxed">{{ $fb->Feed_msg }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    @if($fb->status == 0)
                        <span class="text-xs bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full">Under Review</span>
                        <form method="POST" action="{{ route('admin.feedback.publish', $fb->Feed_id) }}" class="inline">
                            @csrf
                            <button class="text-xs text-emerald-600 hover:text-emerald-800 px-2.5 py-1 rounded border border-emerald-200 hover:bg-emerald-50 transition-colors">
                                Publish
                            </button>
                        </form>
                    @else
                        <span class="text-xs bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full">Published</span>
                        <form method="POST" action="{{ route('admin.feedback.unpublish', $fb->Feed_id) }}" class="inline">
                            @csrf
                            <button class="text-xs text-stone-500 hover:text-amber-700 px-2.5 py-1 rounded border border-stone-200 hover:border-amber-300 transition-colors">
                                Unpublish
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.feedback.delete', $fb->Feed_id) }}"
                          onsubmit="return confirm('Delete this feedback?')" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-stone-300 hover:text-red-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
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
