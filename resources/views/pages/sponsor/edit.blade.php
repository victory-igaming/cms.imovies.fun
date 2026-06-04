@extends('layout.template')

@section('title', 'Edit Sponsored Advertisement | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0 fw-bold">Edit Sponsored Advertisement</h3>
            <small class="text-muted">Update sponsor card: {{ $sponsor->title }}</small>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <form action="{{ route('sponsor.update', $sponsor->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Update Details</h5>
                            </div>

                            <div class="card-body">
                                @include('pages.sponsor.partials.form', ['sponsor' => $sponsor])
                            </div>

                            <div class="card-footer bg-white d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Update Sponsored Ad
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
                                <h5 class="mb-0">Current Preview</h5>
                            </div>

                            <div class="card-body">
                                <div class="rounded-4 p-4 text-white position-relative overflow-hidden"
                                     style="background: linear-gradient(135deg, {{ $sponsor->gradient_from }}, {{ $sponsor->gradient_to }}); min-height: 190px;">
                                    @if($sponsor->image_url)
                                        <img src="{{ $sponsor->image_url }}"
                                             style="position:absolute; right:0; top:0; width:45%; height:100%; object-fit:cover; opacity:.35;">
                                    @endif

                                    <div class="position-relative">
                                        @if($sponsor->badge_text)
                                            <span class="badge bg-light text-dark mb-3">{{ $sponsor->badge_text }}</span>
                                        @endif

                                        <h4 class="fw-bold">{{ $sponsor->title }}</h4>
                                        <p class="opacity-75">{{ $sponsor->subtitle }}</p>

                                        @if($sponsor->cta_text)
                                            <span class="btn btn-sm btn-light">{{ $sponsor->cta_text }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</main>
@endsection