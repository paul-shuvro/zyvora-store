@extends('layouts.admin')

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Editorial Showcase</h1>
                <p class="text-muted mb-0">Manage the Kith-style campaign section shown after Featured Categories.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.edit') }}" class="btn btn-outline-secondary">Products</a>
                <a href="{{ route('home') }}" class="btn btn-outline-dark">View Home</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">Please check the showcase details and upload landscape images up to 6MB.</div>
        @endif

        <form action="{{ route('admin.editorial-showcases.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                @foreach ($showcases as $showcase)
                    <div class="col-12">
                        <div class="card overflow-hidden">
                            <div class="row g-0">
                                <div class="col-lg-5">
                                    <div class="ratio ratio-16x9 bg-light">
                                        @if ($showcase->imageUrl())
                                            <img src="{{ $showcase->imageUrl() }}"
                                                 alt="{{ $showcase->title }}"
                                                 class="w-100 h-100 object-fit-cover"
                                                 style="object-position: {{ $showcase->image_position }};"
                                                 loading="lazy"
                                                 decoding="async">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center text-muted fw-bold">
                                                Landscape image slot {{ $loop->iteration }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-7">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                                            <div>
                                                <h2 class="h5 fw-bold mb-1">Showcase {{ $loop->iteration }}</h2>
                                                <p class="text-muted mb-0">Recommended image ratio: 16:9 landscape.</p>
                                            </div>

                                            <div class="form-check form-switch">
                                                <input type="checkbox"
                                                       name="showcases[{{ $showcase->id }}][status]"
                                                       value="1"
                                                       id="showcase_{{ $showcase->id }}_status"
                                                       class="form-check-input"
                                                       @checked(old("showcases.{$showcase->id}.status", $showcase->status))>
                                                <label for="showcase_{{ $showcase->id }}_status" class="form-check-label">Active</label>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="showcase_{{ $showcase->id }}_title" class="form-label fw-bold">Title</label>
                                                <input type="text"
                                                       name="showcases[{{ $showcase->id }}][title]"
                                                       id="showcase_{{ $showcase->id }}_title"
                                                       value="{{ old("showcases.{$showcase->id}.title", $showcase->title) }}"
                                                       class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="showcase_{{ $showcase->id }}_subtitle" class="form-label fw-bold">Subtitle</label>
                                                <input type="text"
                                                       name="showcases[{{ $showcase->id }}][subtitle]"
                                                       id="showcase_{{ $showcase->id }}_subtitle"
                                                       value="{{ old("showcases.{$showcase->id}.subtitle", $showcase->subtitle) }}"
                                                       class="form-control">
                                            </div>

                                            <div class="col-12">
                                                <label for="showcase_{{ $showcase->id }}_description" class="form-label fw-bold">Description</label>
                                                <textarea name="showcases[{{ $showcase->id }}][description]"
                                                          id="showcase_{{ $showcase->id }}_description"
                                                          rows="2"
                                                          class="form-control">{{ old("showcases.{$showcase->id}.description", $showcase->description) }}</textarea>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="showcase_{{ $showcase->id }}_button_text" class="form-label fw-bold">Button Text</label>
                                                <input type="text"
                                                       name="showcases[{{ $showcase->id }}][button_text]"
                                                       id="showcase_{{ $showcase->id }}_button_text"
                                                       value="{{ old("showcases.{$showcase->id}.button_text", $showcase->button_text) }}"
                                                       class="form-control">
                                            </div>

                                            <div class="col-md-5">
                                                <label for="showcase_{{ $showcase->id }}_button_url" class="form-label fw-bold">Button URL</label>
                                                <input type="text"
                                                       name="showcases[{{ $showcase->id }}][button_url]"
                                                       id="showcase_{{ $showcase->id }}_button_url"
                                                       value="{{ old("showcases.{$showcase->id}.button_url", $showcase->button_url) }}"
                                                       class="form-control"
                                                       placeholder="/categories/fashion">
                                            </div>

                                            <div class="col-md-3">
                                                <label for="showcase_{{ $showcase->id }}_sort_order" class="form-label fw-bold">Order</label>
                                                <input type="number"
                                                       min="0"
                                                       name="showcases[{{ $showcase->id }}][sort_order]"
                                                       id="showcase_{{ $showcase->id }}_sort_order"
                                                       value="{{ old("showcases.{$showcase->id}.sort_order", $showcase->sort_order) }}"
                                                       class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="showcase_{{ $showcase->id }}_image" class="form-label fw-bold">Landscape Image</label>
                                                <input type="file"
                                                       name="images[{{ $showcase->id }}]"
                                                       id="showcase_{{ $showcase->id }}_image"
                                                       class="form-control"
                                                       accept="image/*">
                                            </div>

                                            <div class="col-md-4">
                                                <label for="showcase_{{ $showcase->id }}_image_position" class="form-label fw-bold">Image Focus</label>
                                                <input type="text"
                                                       name="showcases[{{ $showcase->id }}][image_position]"
                                                       id="showcase_{{ $showcase->id }}_image_position"
                                                       value="{{ old("showcases.{$showcase->id}.image_position", $showcase->image_position) }}"
                                                       class="form-control"
                                                       placeholder="center center">
                                            </div>

                                            <div class="col-md-2 d-flex align-items-end">
                                                <label class="form-check mb-2">
                                                    <input type="checkbox"
                                                           name="showcases[{{ $showcase->id }}][remove_image]"
                                                           value="1"
                                                           class="form-check-input">
                                                    <span class="form-check-label">Remove image</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex gap-3">
                <button type="submit" class="btn btn-dark px-4">Save Editorial Showcase</button>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
