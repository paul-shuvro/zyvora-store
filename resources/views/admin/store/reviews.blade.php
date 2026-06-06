@extends('layouts.admin')

@section('admin_content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 fw-bold">Review Management</h1><form><select name="status" class="form-select" onchange="this.form.submit()"><option value="all" @selected($status==='all')>All</option><option value="approved" @selected($status==='approved')>Approved</option><option value="pending" @selected($status==='pending')>Pending</option></select></form></div>
    <div class="card p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Review</th><th>Status</th><th></th></tr></thead><tbody>@forelse($reviews as $review)<tr><td>{{ $review->product?->name }}</td><td>{{ $review->user?->name }}</td><td>{{ $review->rating }}/5</td><td>{{ $review->comment }}</td><td>{{ $review->is_approved ? 'Approved' : 'Pending' }}</td><td><form method="POST" action="{{ route('admin.reviews.update', $review) }}">@csrf @method('PATCH')<input type="hidden" name="is_approved" value="{{ $review->is_approved ? 0 : 1 }}"><button class="btn btn-sm btn-dark">{{ $review->is_approved ? 'Hide' : 'Approve' }}</button></form></td></tr>@empty<tr><td colspan="6">No reviews found.</td></tr>@endforelse</tbody></table>{{ $reviews->links() }}</div>
</section>
@endsection
