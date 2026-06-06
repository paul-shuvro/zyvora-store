@extends('layouts.admin')

@section('admin_content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 fw-bold">Customers</h1><form><input name="search" value="{{ $search }}" class="form-control" placeholder="Search customers"></form></div>
    <div class="card p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Orders</th><th>Reviews</th><th>Total Spent</th></tr></thead><tbody>@forelse($customers as $customer)<tr><td>{{ $customer->name }}</td><td>{{ $customer->email }}</td><td>{{ $customer->orders_count }}</td><td>{{ $customer->reviews_count }}</td><td>${{ number_format((float) ($customer->total_spent ?? 0), 2) }}</td></tr>@empty<tr><td colspan="5">No customers found.</td></tr>@endforelse</tbody></table>{{ $customers->links() }}</div>
</section>
@endsection
