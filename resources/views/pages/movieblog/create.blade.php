@extends('layout.template')

@section('title', 'New Movie Blog | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">New Movie Blog</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header"><div class="card-title">Fill Movie Blog Details</div></div>

                        <!-- Ensure the route matches your MovieBlog controller -->
                        <form action="{{ route('movieblogs.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">

                                      <!-- Select Movie -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Related Movie</label>
                                        <select name="movie_id" class="form-select" required>
                                            <option value="">-- Select Movie --</option>
                                            @foreach($movies as $movie)
                                                <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                     <!-- TMDB ID -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">TMDB ID (Reference)</label>
                                        <input type="text" name="tmdb_id" class="form-control" 
                                            value="{{ isset($blog) ? $blog->tmdb_id : old('tmdb_id') }}" 
                                            placeholder="e.g. 622">
                                    </div>

                                    <!-- Title -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Blog Title</label>
                                        <input type="text" name="title" class="form-control" placeholder="Enter movie title" required>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category</label>
                                        <input type="text" name="category" class="form-control" placeholder="e.g. Review, News">
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="mb-3">
                                    <label class="form-label">Blog Content</label>
                                    <textarea name="content" class="form-control" rows="5" required placeholder="Write your blog content here..."></textarea>
                                </div>

                                <div class="row">
                                    <!-- Director -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Director</label>
                                        <input type="text" name="director" class="form-control">
                                    </div>
                                    <!-- Genre -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Genre</label>
                                        <input type="text" name="genre" class="form-control" placeholder="e.g. Action, Drama">
                                    </div>
                                    <!-- Release Date -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Release Date</label>
                                        <input type="date" name="release_date" class="form-control">
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Profit -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Box Office / Profit</label>
                                        <input type="text" name="profit" class="form-control" placeholder="e.g. $500M">
                                    </div>
                                    <!-- Author -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Author Name</label>
                                        <input type="text" name="author" class="form-control" value="{{ Auth::user()->name }}">
                                    </div>
                                    <!-- Status -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1">Active (Published)</option>
                                            <option value="0">Inactive (Draft)</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Image Upload -->
                                <div class="mb-3">
                                    <label class="form-label">Featured Image</label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Create Blog Post</button>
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