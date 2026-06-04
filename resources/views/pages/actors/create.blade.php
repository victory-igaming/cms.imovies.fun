@extends('layout.template')

@section('title', 'New Actor | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Add New Actor</h3></div>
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
                        <div class="card-header"><div class="card-title">Actor Specifications</div></div>

                        <form action="{{ route('actors.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Actor Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter actor's full name" value="{{ old('name') }}" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">TMDB Person ID (Optional)</label>
                                        <input type="text" name="tmdb_id" class="form-control" placeholder="e.g. 287" value="{{ old('tmdb_id') }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Biography</label>
                                    <textarea name="biography" class="form-control" rows="4" placeholder="Brief biography of the actor...">{{ old('biography') }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" name="birthday" class="form-control" value="{{ old('birthday') }}">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Place of Birth</label>
                                        <input type="text" name="place_of_birth" class="form-control" placeholder="e.g. Oklahoma, USA" value="{{ old('place_of_birth') }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Profile Image (Headshot)</label>
                                    <input type="file" name="profile_path" class="form-control">
                                    <div class="form-text">Recommended size: 600x900px (Portrait format)</div>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <a href="{{ route('actors.index') }}" class="btn btn-secondary">Discard</a>
                                <button type="submit" class="btn btn-primary">Save Actor</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection