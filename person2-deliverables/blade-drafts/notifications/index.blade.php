{{-- DRAFT (Person 2). Full notification history page. Expects: $notifications (paginated). --}}
@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">PAThrive &rsaquo; <span>Notifications</span></div>
        <h1>Notifications</h1>
    </div>
    <form method="POST" action="{{ route('notifications.readAll') }}">
        @csrf
        <button type="submit" class="btn btn-outline">Mark all read</button>
    </form>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

<div class="card">
    <div class="card-body" style="padding:0">
        @forelse ($notifications as $n)
            <div class="notif-row {{ $n->is_read ? '' : 'unread' }}">
                <div>
                    <div class="notif-message">{{ $n->message }}</div>
                    <div class="notif-time">{{ $n->created_at->format('M d, Y g:i A') }}</div>
                </div>
                @unless ($n->is_read)
                    <form method="POST" action="{{ route('notifications.markRead', $n) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline">
                            {{ $n->link ? 'Open' : 'Mark read' }}
                        </button>
                    </form>
                @endunless
            </div>
        @empty
            <div class="empty-state" style="padding:48px">No notifications yet.</div>
        @endforelse
    </div>
    <div class="card-footer">{{ $notifications->links() }}</div>
</div>
@endsection
