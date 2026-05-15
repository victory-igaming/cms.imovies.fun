@extends('layout.template')

@section('title', 'Edit Advertisement | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Edit Advertisement</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header"><div class="card-title">Update Details for: {{ $add->title }}</div></div>

                        <!-- 1. Change route to update and pass the ID -->
                        <form action="{{ route('adds.update', $add->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- 2. Add the PUT method for Laravel spoofing -->
                            @method('PUT')
                            
                            <div class="card-body">
                                <div class="row">
                                    <!-- Title -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control" value="{{ $add->title }}" required>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category ID</label>
                                        <input type="number" name="category" class="form-control" value="{{ $add->category }}">
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3">{{ $add->description }}</textarea>
                                </div>

                                <div class="row">
                                    <!-- Video URL -->
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label">Video URL</label>
                                        <input type="text" name="videoUrl" class="form-control" value="{{ $add->videoUrl }}">
                                    </div>
                                    <!-- Duration -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Duration</label>
                                        <input type="text" name="duration" class="form-control" value="{{ $add->duration }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Display Order -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" name="display_order" class="form-control" value="{{ $add->display_order }}">
                                    </div>
                                    <!-- Status -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1" {{ $add->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ $add->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update Advertisement</button>
                                <a href="{{ route('adds.index') }}" class="btn btn-default">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection