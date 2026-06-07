@extends('layouts.admin')

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Announcement Bar</h1>
                <p class="text-muted mb-0">Edit the rotating messages shown above the storefront header.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-dark">View Home</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">Please check the announcement message, order, and status fields.</div>
        @endif

        <form action="{{ route('admin.announcements.update') }}" method="POST">
            @csrf

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h2 class="h5 fw-bold mb-0">Current Messages</h2>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Message</th>
                                <th style="width: 140px;">Order</th>
                                <th style="width: 120px;">Active</th>
                                <th style="width: 120px;">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($announcements as $announcement)
                                <tr>
                                    <td>
                                        <input type="text"
                                               name="announcements[{{ $announcement->id }}][message]"
                                               value="{{ old("announcements.{$announcement->id}.message", $announcement->message) }}"
                                               class="form-control">
                                    </td>
                                    <td>
                                        <input type="number"
                                               min="0"
                                               name="announcements[{{ $announcement->id }}][sort_order]"
                                               value="{{ old("announcements.{$announcement->id}.sort_order", $announcement->sort_order) }}"
                                               class="form-control">
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input type="checkbox"
                                                   name="announcements[{{ $announcement->id }}][status]"
                                                   value="1"
                                                   id="announcement_{{ $announcement->id }}_status"
                                                   class="form-check-input"
                                                   @checked(old("announcements.{$announcement->id}.status", $announcement->status))>
                                            <label for="announcement_{{ $announcement->id }}_status" class="form-check-label">Show</label>
                                        </div>
                                    </td>
                                    <td>
                                        <label class="form-check">
                                            <input type="checkbox"
                                                   name="announcements[{{ $announcement->id }}][delete]"
                                                   value="1"
                                                   class="form-check-input">
                                            <span class="form-check-label">Delete</span>
                                        </label>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted">No announcement messages yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h2 class="h5 fw-bold mb-0">Add New Message</h2>
                </div>

                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-8">
                            <label for="new_message" class="form-label fw-bold">Message</label>
                            <input type="text"
                                   name="new_message"
                                   id="new_message"
                                   value="{{ old('new_message') }}"
                                   class="form-control"
                                   placeholder="Example: Free shipping this weekend">
                        </div>

                        <div class="col-lg-2">
                            <label for="new_sort_order" class="form-label fw-bold">Order</label>
                            <input type="number"
                                   min="0"
                                   name="new_sort_order"
                                   id="new_sort_order"
                                   value="{{ old('new_sort_order', $announcements->max('sort_order') + 1) }}"
                                   class="form-control">
                        </div>

                        <div class="col-lg-2">
                            <div class="form-check form-switch mb-2">
                                <input type="checkbox"
                                       name="new_status"
                                       value="1"
                                       id="new_status"
                                       class="form-check-input"
                                       checked>
                                <label for="new_status" class="form-check-label">Show</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-3">
                <button type="submit" class="btn btn-dark px-4">Save Announcements</button>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
