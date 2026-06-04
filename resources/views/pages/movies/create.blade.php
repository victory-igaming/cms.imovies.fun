@extends('layout.template')

@section('title', 'New Movie | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Add New Movie</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-10">
                    {{-- Display Validation Errors --}}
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
                        <div class="card-header"><div class="card-title">Movie Specifications</div></div>

                        <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    
                                    <!-- Title -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Movie Title</label>
                                        <input type="text" name="title" class="form-control" placeholder="Enter movie title" value="{{ old('title') }}" required>
                                    </div>

                                    <!-- TMDB ID (Useful for your Sync logic) -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">TMDB ID (Optional)</label>
                                        <input type="text" name="tmdb_id" class="form-control" placeholder="e.g. 622" value="{{ old('tmdb_id') }}">
                                    </div>
                                </div>

                                <!-- Description / Synopsis -->
                                <div class="mb-3">
                                    <label class="form-label">Synopsis / Description</label>
                                    <textarea name="overview" class="form-control" rows="4" placeholder="Brief summary of the movie...">{{ old('overview') }}</textarea>
                                </div>

                                <div class="row">
                                    <!-- Director -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Director</label>
                                        <input type="text" name="director" class="form-control" value="{{ old('director') }}">
                                    </div>
                                    <!-- Genre -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Genre</label>
                                        <input type="text" name="genre" class="form-control" placeholder="e.g. Action, Sci-Fi" value="{{ old('genre') }}">
                                    </div>
                                    <!-- Release Date -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Release Date</label>
                                        <input type="date" name="release_date" class="form-control" value="{{ old('release_date') }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Rating / Vote Average -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">TMDB Rating</label>
                                        <input type="number" step="0.1" name="vote_average" class="form-control" placeholder="e.g. 6.2" value="{{ old('vote_average') }}">
                                    </div>
                                    
                                    <!-- Status -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Visibility</label>
                                        <select name="status" class="form-select">
                                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Public</option>
                                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Private / Draft</option>
                                        </select>
                                    </div>

                                    <!-- Runtime -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Runtime (Minutes)</label>
                                        <input type="number" name="runtime" class="form-control" placeholder="e.g. 120" value="{{ old('runtime') }}">
                                    </div>
                                </div>

                                <!-- Poster Upload -->
                                <div class="mb-3">
                                    <label class="form-label">Movie Poster</label>
                                    <input type="file" name="poster_path" class="form-control">
                                    <div class="form-text">Recommended size: 500x750px (Portrait)</div>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <a href="{{ route('movies.index') }}" class="btn btn-secondary">Discard</a>
                                <button type="submit" class="btn btn-primary">Save Movie</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection