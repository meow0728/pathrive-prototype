{{-- DRAFT (Person 2). Topbar bell partial — include in layouts.app topbar:
     @include('layouts.partials.notification-dropdown')
     Data ($unreadCount, $latestUnread) comes from the view composer sketched in
     controller-drafts/NotificationController.php. Mirrors the old prototype's bell. --}}
<div class="topbar-icon-btn notif-btn" title="Notifications" onclick="toggleNotifDropdown()" style="position:relative">
    &#128276;
    @if ($unreadCount > 0)
        <span class="notif-badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
    @endif

    <div id="notifDropdown" class="notif-dropdown" style="display:none">
        <div class="notif-dropdown-header">
            <span>Notifications</span>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="btn-link small">Mark all read</button>
                </form>
            @endif
        </div>
        <div class="notif-dropdown-body">
            @forelse ($latestUnread as $n)
                <a href="{{ route('notifications.markRead', $n) }}"
                   onclick="event.preventDefault(); document.getElementById('notif-read-{{ $n->id }}').submit()"
                   class="notif-item unread">
                    <div class="notif-message">{{ $n->message }}</div>
                    <div class="notif-time">{{ $n->created_at->format('M d, g:i A') }}</div>
                </a>
                <form id="notif-read-{{ $n->id }}" method="POST"
                      action="{{ route('notifications.markRead', $n) }}" style="display:none">
                    @csrf
                    @method('PATCH')
                </form>
            @empty
                <div class="notif-empty">No new notifications</div>
            @endforelse
        </div>
        <a href="{{ route('notifications.index') }}" class="notif-dropdown-footer">View all</a>
    </div>
</div>

<script>
    function toggleNotifDropdown() {
        const d = document.getElementById('notifDropdown');
        d.style.display = d.style.display === 'none' ? 'block' : 'none';
    }
    document.addEventListener('click', e => {
        if (!e.target.closest('.notif-btn')) {
            const d = document.getElementById('notifDropdown');
            if (d) d.style.display = 'none';
        }
    });
</script>
