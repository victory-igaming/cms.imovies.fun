@extends('layout.template')

@section('title', 'New Advertisement | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">New Advertisement</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-10">
                    <div class="card card-primary card-outline mb-4">
                        <div class="card-header"><div class="card-title">Fill Advertisement Details</div></div>

                        <form action="{{ route('adds.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <!-- Title -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>

                                    <!-- Category -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category ID</label>
                                        <input type="number" name="category" class="form-control" value="0">
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="row">
                                    <!-- Video URL -->
                                   <div class="col-md-8 mb-3">
                                    <label class="form-label">Upload Advertisement Video</label>
                                    <input type="file" name="video_file" class="form-control" accept="video/*">
                                    <div class="form-text">Supported formats: MP4, MOV, AVI (Max 50MB)</div>
                                </div>
                                    <!-- Duration -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Duration</label>
                                        <input type="text" name="duration" class="form-control" placeholder="e.g. 00:30">
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Display Order -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" name="display_order" class="form-control" value="0">
                                    </div>
                                    <!-- Status -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Save Advertisement</button>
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