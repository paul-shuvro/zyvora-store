@extends('layouts.admin')

@section('admin_content')
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Hero Images</h1>
                <p class="text-muted mb-0">Upload images for each homepage hero banner.</p>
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
                Please upload valid image files up to 4MB.
            </div>
        @endif

        <form action="{{ route('admin.hero.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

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
                    Save Images
                </button>

                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
