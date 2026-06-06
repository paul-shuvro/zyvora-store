@extends('layouts.admin')

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Hero Section</h1>
                <p class="text-muted mb-0">Edit the homepage hero content, buttons, and images.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.edit') }}" class="btn btn-outline-secondary">
                    Products
                </a>

                <a href="{{ route('admin.categories.edit') }}" class="btn btn-outline-secondary">
                    Categories
                </a>

                <a href="{{ route('home') }}" class="btn btn-outline-dark">
                    View Home
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Please check the hero content and upload valid image files up to 4MB.
            </div>
        @endif

        <form action="{{ route('admin.hero.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h2 class="h5 fw-bold mb-0">Hero Content</h2>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="badge_text" class="form-label fw-bold">Badge Text</label>
                            <input type="text" name="badge_text" id="badge_text" class="form-control @error('badge_text') is-invalid @enderror" value="{{ old('badge_text', $heroSection->content('badge_text')) }}">
                            @error('badge_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="title" class="form-label fw-bold">Main Title</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $heroSection->content('title')) }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $heroSection->content('description')) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="primary_button_text" class="form-label fw-bold">Primary Button Text</label>
                            <input type="text" name="primary_button_text" id="primary_button_text" class="form-control @error('primary_button_text') is-invalid @enderror" value="{{ old('primary_button_text', $heroSection->content('primary_button_text')) }}">
                            @error('primary_button_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="primary_button_url" class="form-label fw-bold">Primary Button URL</label>
                            <input type="text" name="primary_button_url" id="primary_button_url" class="form-control @error('primary_button_url') is-invalid @enderror" value="{{ old('primary_button_url', $heroSection->content('primary_button_url')) }}" placeholder="/products">
                            @error('primary_button_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="secondary_button_text" class="form-label fw-bold">Secondary Button Text</label>
                            <input type="text" name="secondary_button_text" id="secondary_button_text" class="form-control @error('secondary_button_text') is-invalid @enderror" value="{{ old('secondary_button_text', $heroSection->content('secondary_button_text')) }}">
                            @error('secondary_button_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="secondary_button_url" class="form-label fw-bold">Secondary Button URL</label>
                            <input type="text" name="secondary_button_url" id="secondary_button_url" class="form-control @error('secondary_button_url') is-invalid @enderror" value="{{ old('secondary_button_url', $heroSection->content('secondary_button_url')) }}" placeholder="/categories/fashion">
                            @error('secondary_button_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card h-100">
                        <img src="{{ $heroSection->imageUrl('main_image') }}" class="card-img-top object-fit-cover" style="height: 220px;" alt="Main hero preview" loading="lazy" decoding="async">
                        <div class="card-body">
                            <label for="main_image" class="form-label fw-bold">Main Hero Image</label>
                            <input type="file" name="main_image" id="main_image" class="form-control @error('main_image') is-invalid @enderror" accept="image/*">
                            @error('main_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100">
                        <img src="{{ $heroSection->imageUrl('electronics_image') }}" class="card-img-top object-fit-cover" style="height: 220px;" alt="Electronic banner preview" loading="lazy" decoding="async">
                        <div class="card-body">
                            <label for="electronics_image" class="form-label fw-bold">Electronic Image</label>
                            <input type="file" name="electronics_image" id="electronics_image" class="form-control @error('electronics_image') is-invalid @enderror" accept="image/*">
                            @error('electronics_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100">
                        <img src="{{ $heroSection->imageUrl('fashion_image') }}" class="card-img-top object-fit-cover" style="height: 220px;" alt="Fashion banner preview" loading="lazy" decoding="async">
                        <div class="card-body">
                            <label for="fashion_image" class="form-label fw-bold">Fashion Image</label>
                            <input type="file" name="fashion_image" id="fashion_image" class="form-control @error('fashion_image') is-invalid @enderror" accept="image/*">
                            @error('fashion_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-3">
                <button type="submit" class="btn btn-dark px-4">
                    Save Hero Section
                </button>

                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
