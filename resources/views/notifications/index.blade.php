@extends('layouts.app')

@section('title', 'Notifications')

@section('actions')
    @if (auth()->user()->unreadNotifications()->exists())
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Mark all as read</button>
        </form>
    @endif
@endsection

@section('content')
    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $notification)
                <a href="{{ route('notifications.open', $notification->id) }}"
                    class="list-group-item list-group-item-action {{ $notification->unread() ? 'fw-bold' : '' }}">
                    <div class="d-flex justify-content-between">
                        <div>{{ $notification->data['title'] }}</div>
                        <div class="small text-secondary ms-3">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                    <div>{{ $notification->data['message'] }}</div>
                </a>
            @empty
                <div class="list-group-item text-secondary">No notifications yet.</div>
            @endforelse
        </div>

        @if ($notifications->hasPages())
            <div class="card-footer">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
@endsection
