@include('shared.header', ['title' => 'Notifications | Smart Blood Donor'])

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="fas fa-bell text-danger me-2"></i> Notifications</h3>
    <form method="POST" action="{{ route('notifications.readAll') }}">
        @csrf
        <button class="btn btn-outline-secondary btn-sm">Mark all as read</button>
    </form>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="list-group list-group-flush">
        @forelse($notifications as $n)
            <a href="{{ route('notifications.open', $n->id) }}" class="list-group-item list-group-item-action {{ $n->read_at ? '' : 'notification-unread' }}">
                <div class="d-flex justify-content-between gap-3">
                    <div class="d-flex gap-2">
                        <span class="activity-icon"><i class="fas {{ $n->data['icon'] ?? 'fa-bell' }}"></i></span>
                        <div>
                            <strong>{{ $n->data['title'] ?? 'Notification' }}</strong>
                            <p class="mb-1 text-muted small">{{ $n->data['message'] ?? '' }}</p>
                        </div>
                    </div>
                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                </div>
            </a>
        @empty
            <div class="p-4 text-center text-muted">No notifications yet.</div>
        @endforelse
    </div>
</div>

<div class="mt-3">{{ $notifications->links() }}</div>

@include('shared.footer')