@extends('layout.template')

@section('title', 'Edit Movie Blog | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Edit Movie Blog</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header">
                            <div class="card-title">Update Details for: {{ $blog->title }}</div>
                        </div>

                        <!-- 1. Form Action updated to movieblogs.update -->
                        <form action="{{ route('movieblogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- 2. Method Spoofing for PUT -->
                            @method('PUT')
                            
                            <div class="card-body">
                                <div class="row">

                                     <!-- Select Movie -->
                                    <div class="col-md-6 mb-3">
                                    <label class="form-label">Related Movie</label>
                                    <select name="movie_id" class="form-select" required>
                                        <option value="">-- Select Movie --</option>
                                        @foreach($movies as $movie)
                                            <option value="{{ $movie->id }}" 
                                                {{ $blog->movie_id == $movie->id ? 'selected' : '' }}>
                                                {{ $movie->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                 <!-- TMDB ID -->
                                    <div class="col-md-6  mb-3">
                                        <label class="form-label">TMDB ID (Reference)</label>
                                        <input type="text" name="tmdb_id" class="form-control" 
                                            value="{{ isset($blog) ? $blog->tmdb_id : old('tmdb_id') }}" 
                                            placeholder="e.g. 622">
                                    </div>

                                    <!-- Title -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Blog Title</label>
                                        <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category</label>
                                        <input type="text" name="category" class="form-control" value="{{ $blog->category }}">
                                    </div>
                                </div>

                                <!-- Content (Replaces Description) -->
                                <div class="mb-3">
                                    <label class="form-label">Blog Content</label>
                                    <textarea name="content" class="form-control" rows="5" required>{{ $blog->content }}</textarea>
                                </div>

                                <div class="row">
                                    <!-- Director -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Director</label>
                                        <input type="text" name="director" class="form-control" value="{{ $blog->director }}">
                                    </div>
                                    <!-- Genre -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Genre</label>
                                        <input type="text" name="genre" class="form-control" value="{{ $blog->genre }}">
                                    </div>
                                    <!-- Release Date -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Release Date</label>
                                        <input type="date" name="release_date" class="form-control" value="{{ $blog->release_date }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Profit -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Box Office / Profit</label>
                                        <input type="text" name="profit" class="form-control" value="{{ $blog->profit }}">
                                    </div>
                                    <!-- Author -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Author</label>
                                        <input type="text" name="author" class="form-control" value="{{ $blog->author }}">
                                    </div>
                                    <!-- Status -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1" {{ $blog->status == 1 ? 'selected' : '' }}>Active (Published)</option>
                                            <option value="0" {{ $blog->status == 0 ? 'selected' : '' }}>Inactive (Draft)</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Current Image Preview & Upload -->
                                <div class="mb-3">
                                    <label class="form-label">Featured Image</label>
                                    @if($blog->image)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $blog->image) }}" alt="Current Image" style="height: 100px; border-radius: 5px;">
                                        </div>
                                    @endif
                                    <input type="file" name="image" class="form-control">
                                    <small class="text-muted">Leave blank if you don't want to change the image.</small>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update Blog Post</button>
                                <a href="{{ route('movieblogs.index') }}" class="btn btn-default">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection