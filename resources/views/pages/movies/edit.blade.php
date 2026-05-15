@extends('layout.template')

@section('title', 'Edit Movie | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Edit Movie</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-10">
                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Update Details for: {{ $movie->title }}</div>
                        </div>

                        <form action="{{ route('movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="card-body">
                                <div class="row">
                                    <!-- Title -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Movie Title</label>
                                        <input type="text" name="title" class="form-control" value="{{ old('title', $movie->title) }}" required>
                                    </div>

                                    <!-- TMDB ID -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">TMDB ID</label>
                                        <input type="text" name="tmdb_id" class="form-control" value="{{ old('tmdb_id', $movie->tmdb_id) }}">
                                    </div>
                                </div>

                                <!-- Overview / Synopsis -->
                                <div class="mb-3">
                                    <label class="form-label">Synopsis / Description</label>
                                    <textarea name="overview" class="form-control" rows="5" required>{{ old('overview', $movie->overview) }}</textarea>
                                </div>

                                <div class="row">
                                    <!-- Director -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Director</label>
                                        <input type="text" name="director" class="form-control" value="{{ old('director', $movie->director) }}">
                                    </div>
                                    <!-- Genre -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Genre</label>
                                        <input type="text" name="genre" class="form-control" value="{{ old('genre', $movie->genre) }}">
                                    </div>
                                    <!-- Release Date -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Release Date</label>
                                        <input type="date" name="release_date" class="form-control" value="{{ old('release_date', $movie->release_date) }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Rating -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">TMDB Rating</label>
                                        <input type="number" step="0.1" name="vote_average" class="form-control" value="{{ old('vote_average', $movie->vote_average) }}">
                                    </div>
                                    <!-- Runtime -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Runtime (Minutes)</label>
                                        <input type="number" name="runtime" class="form-control" value="{{ old('runtime', $movie->runtime) }}">
                                    </div>
                                    <!-- Status -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1" {{ old('status', $movie->status) == 1 ? 'selected' : '' }}>Public</option>
                                            <option value="0" {{ old('status', $movie->status) == 0 ? 'selected' : '' }}>Private / Draft</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Poster Image -->
                                <div class="mb-3">
                                    <label class="form-label">Movie Poster</label>
                                    @if($movie->poster_path)
                                        <div class="mb-2">
                                            {{-- Check if path is a URL (TMDB) or local storage --}}
                                            @php 
                                                $posterUrl = str_starts_with($movie->poster_path, 'http') 
                                                    ? $movie->poster_path 
                                                    : asset('storage/' . $movie->poster_path);
                                            @php
                                            <img src="{{ $posterUrl }}" alt="Current Poster" style="height: 150px; border: 1px solid #ddd; border-radius: 5px;">
                                        </div>
                                    @endif
                                    <input type="file" name="poster_path" class="form-control">
                                    <small class="text-muted">Upload a new file to change the poster, or leave blank to keep current.</small>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Movie</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection