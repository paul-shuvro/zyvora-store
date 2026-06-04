@extends('layouts.customer')

@push('styles')
<style>
    .zyvora-activity-list{overflow:hidden;border:1px solid #e5e1d5;border-radius:8px;background:#fff}.zyvora-activity-row{display:grid;grid-template-columns:44px minmax(0,1fr) auto;gap:14px;align-items:center;padding:17px 20px;border-bottom:1px solid #efede5}
    .zyvora-activity-row:last-child{border-bottom:0}.zyvora-activity-icon{width:40px;height:40px;display:grid;place-items:center;border-radius:7px;background:#fff0e6;color:#ff6600}
    .zyvora-activity-row strong,.zyvora-activity-row span,.zyvora-activity-row small{display:block}.zyvora-activity-row span{color:#68727d;font-size:12px}.zyvora-activity-row small{color:#92989e;font-size:11px;text-align:right}
    @media(max-width:650px){.zyvora-activity-row{grid-template-columns:40px minmax(0,1fr)}.zyvora-activity-row small{grid-column:2;text-align:left}}
</style>
@endpush

@section('customer_content')
<div class="zyvora-customer-overview-head"><span class="zyvora-customer-kicker">Security</span><h1>Account Activity</h1><p>Review important actions made from your customer account.</p></div>
<div class="zyvora-activity-list">
    @forelse($activities as $activity)
        <div class="zyvora-activity-row">
            <div class="zyvora-activity-icon"><i class="bi bi-shield-check"></i></div>
            <div><strong>{{ str($activity->type)->replace('_', ' ')->title() }}</strong><span>{{ $activity->description }}{{ $activity->ip_address ? ' / IP '.$activity->ip_address : '' }}</span></div>
            <small>{{ $activity->created_at->format('M d, Y') }}<br>{{ $activity->created_at->format('h:i A') }}</small>
        </div>
    @empty
        <div class="zyvora-customer-empty">No account activity recorded yet.</div>
    @endforelse
</div>
<div class="mt-4">{{ $activities->links() }}</div>
@endsection
