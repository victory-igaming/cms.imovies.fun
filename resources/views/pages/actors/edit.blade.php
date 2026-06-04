@extends('layout.template')

@section('title', 'Edit Actor | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Edit Actor Profile</h3></div>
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
                            <div class="card-title">Update Details for: {{ $actor->name }}</div>
                        </div>

                        <form action="{{ route('actors.update', $actor->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Actor Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $actor->name) }}" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">TMDB Person ID</label>
                                        <input type="text" name="tmdb_id" class="form-control" value="{{ old('tmdb_id', $actor->tmdb_id) }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Biography</label>
                                    <textarea name="biography" class="form-control" rows="5">{{ old('biography', $actor->biography) }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" name="birthday" class="form-control" value="{{ old('birthday', $actor->birthday ? \Carbon\Carbon::parse($actor->birthday)->format('Y-m-d') : '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Place of Birth</label>
                                        <input type="text" name="place_of_birth" class="form-control" value="{{ old('place_of_birth', $actor->place_of_birth) }}" placeholder="e.g. London, UK">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Profile Image (Headshot)</label>
                                    @if($actor->profile_path)
                                        <div class="mb-2">
                                            @php 
                                                $profileUrl = str_starts_with($actor->profile_path, 'http') 
                                                    ? $actor->profile_path 
                                                    : asset('storage/' . $actor->profile_path);
                                            @endphp
                                            <img src="{{ $profileUrl }}" alt="Current Profile" style="height: 150px; border: 1px solid #ddd; border-radius: 5px; object-fit: cover;">
                                        </div>
                                    @endif
                                    <input type="file" name="profile_path" class="form-control">
                                    <small class="text-muted">Upload a new image file to replace the current headshot, or leave blank to keep it.</small>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <a href="{{ route('actors.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Actor</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection