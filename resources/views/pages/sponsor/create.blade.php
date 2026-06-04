@extends('layout.template')

@section('title', 'New Sponsored Advertisement | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0 fw-bold">New Sponsored Advertisement</h3>
            <small class="text-muted">Create a modern sponsored card for your Next.js sidebar.</small>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <form action="{{ route('sponsor.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Sponsor Details</h5>
                            </div>

                            <div class="card-body">
                                @include('pages.sponsor.partials.form', ['sponsor' => null])
                            </div>

                            <div class="card-footer bg-white d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Save Sponsored Ad
                                </button>

                                <a href="{{ route('sponsor.index') }}" class="btn btn-light">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Design Idea</h5>
                            </div>

                            <div class="card-body">
                                <div class="rounded-4 p-4 text-white"
                                     style="background: linear-gradient(135deg, #06b6d4, #2563eb);">
                                    <span class="badge bg-light text-dark mb-3">Sponsored</span>
                                    <h4 class="fw-bold">Premium Streaming</h4>
                                    <p class="mb-3 opacity-75">Enjoy ultra HD streaming experience.</p>
                                    <span class="btn btn-sm btn-light">Explore Now</span>
                                </div>

                                <p class="text-muted mt-3 mb-0 small">
                                    Use clean title, short subtitle, soft gradient and optional image.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</main>
@endsection