@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <p class="subtle-label mb-1">Updates</p>
        <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">Notifications</h1>
    </div>
    <form method="POST" action="{{ route((session('role') == 0 ? 'admin' : (session('role') == 1 ? 'customer' : 'staff')) . '.notifications.read-all') }}">
        @csrf
        <button class="secondary-btn text-xs px-4 py-2">Mark all as read</button>
    </form>
</div>

<div class="glass-panel overflow-hidden">
    @if($notifications->isEmpty())
        <div class="p-10 text-center text-slate-500">No notifications yet.</div>
    @else
        <div class="divide-y divide-stone-100">
            @foreach($notifications as $note)
                <div class="p-5 {{ !$note->Is_read ? 'bg-amber-50/40' : '' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-medium text-slate-800">{{ $note->Title }}</p>
                            @if($note->Message)<p class="text-sm text-slate-600 mt-1">{{ $note->Message }}</p>@endif
                            <p class="text-xs text-slate-400 mt-1">{{ optional($note->Created_at)->format('d M Y, H:i') }}</p>
                            @if($note->Link)
                                <a href="{{ $note->Link }}" class="text-xs text-slate-700 hover:underline mt-2 inline-block">Open</a>
                            @endif
                        </div>
                        @if(!$note->Is_read)
                            <form method="POST" action="{{ route((session('role') == 0 ? 'admin' : (session('role') == 1 ? 'customer' : 'staff')) . '.notifications.read', $note->Not_id) }}">
                                @csrf
                                <button class="text-xs px-3 py-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50">Mark read</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="p-4">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
