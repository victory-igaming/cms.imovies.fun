<?php
@extends('layout.template')

@section('title', 'Movie List | iMovies')

@section('content')
<!-- Movie Player Section -->
<div class="movie-player">
    <!-- Your video player code here -->
</div>

<!-- Related Blogs Section -->
<div class="mt-5">
    <h3>Related Articles & Updates</h3>
    <div class="row">
        @forelse($movie->blogs as $blog)
            <div class="col-md-4">
                <div class="card">
                    <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top">
                    <div class="card-body">
                        <h5>{{ $blog->title }}</h5>
                        <p>{{ Str::limit($blog->content, 100) }}</p>
                        <a href="{{ route('movieblogs.show', $blog->id) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No blogs found for this movie.</p>
        @endforelse
    </div>
</div>
@endpush