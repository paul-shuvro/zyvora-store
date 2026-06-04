@extends('layouts.customer')

@push('styles')
<style>
    .zyvora-notification-list{display:grid;gap:12px}.zyvora-notification{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:14px;align-items:center;padding:18px;border:1px solid #e5e1d5;border-radius:8px;background:#fff;color:#17191c}
    .zyvora-notification.is-unread{border-left:4px solid #ff6600}.zyvora-notification-icon{width:44px;height:44px;display:grid;place-items:center;border-radius:50%;background:#fff0e6;color:#ff6600}
    .zyvora-notification strong,.zyvora-notification span,.zyvora-notification small{display:block}.zyvora-notification span{margin-top:3px;color:#68727d;font-size:13px}.zyvora-notification small{color:#92989e;font-size:11px}
    .zyvora-notification-action{padding:8px 11px;border:1px solid #e1ddd0;border-radius:6px;color:#17191c;font-size:12px;font-weight:800}
    @media(max-width:650px){.zyvora-notification{grid-template-columns:40px minmax(0,1fr)}.zyvora-notification-action{grid-column:2;justify-self:start}}
</style>
@endpush

@section('customer_content')
<div class="zyvora-customer-overview-head d-flex justify-content-between align-items-start gap-3">
    <div><span class="zyvora-customer-kicker">Updates</span><h1>Notifications</h1><p>Order and account updates, kept together.</p></div>
    @if ($notifications->whereNull('read_at')->isNotEmpty())
        <form action="{{ route('notifications.read-all') }}" method="POST">@csrf @method('PATCH')<button class="zyvora-order-secondary-btn">Mark all read</button></form>
    @endif
</div>
<div class="zyvora-notification-list">
    @forelse($notifications as $notification)
        <article class="zyvora-notification {{ $notification->read_at ? '' : 'is-unread' }}">
            <div class="zyvora-notification-icon"><i class="bi bi-bell-fill"></i></div>
            <div><strong>{{ $notification->title }}</strong><span>{{ $notification->message }}</span><small>{{ $notification->created_at->diffForHumans() }}</small></div>
            <a class="zyvora-notification-action" href="{{ route('notifications.read', $notification) }}">{{ $notification->action_url ? 'View' : 'Mark read' }}</a>
        </article>
    @empty
        <div class="zyvora-customer-panel"><div class="zyvora-customer-empty">You are all caught up.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
