<a href="{{ route('notifications.read', $notification->id) }}"
    @class(['fm-notif-item', $class, 'unread' => ! $notification->read_at])>
    {{ $notification->data['message'] ?? '' }}
    <small>{{ $notification->created_at->diffForHumans() }}</small>
</a>
