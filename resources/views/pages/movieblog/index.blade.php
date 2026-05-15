@extends('layout.template')

@section('title', 'Movie Blog List | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Movie Blog List</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <!-- Updated route to movieblogs.create -->
                    <a href="{{ route('movieblogs.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add New Blog
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <!-- Success Message Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
             @elseif (session('danger'))            
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('danger') }}
                    <button type="button" class="btn-close" data-bs-alert="dismiss" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">All Movie Blogs</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">ID</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Genre</th>
                                        <th>Author</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th style="width: 150px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($blogs as $blog)
                                    <tr class="align-middle">
                                        <td>{{ $blog->id }}</td>
                                        <td>
                                            @if($blog->image)
                                                <img src="{{ asset('storage/' . $blog->image) }}" alt="Thumbnail" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <span class="text-muted small">No Image</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $blog->title }}</strong><br>
                                            <small class="text-muted">{{ $blog->category }}</small>
                                        </td>
                                        <td>{{ $blog->genre ?? 'N/A' }}</td>
                                        <td>{{ $blog->author }}</td>
                                        <td>
                                            @if($blog->status == 1)
                                                <span class="badge text-bg-success">Published</span>
                                            @else
                                                <span class="badge text-bg-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td>{{ $blog->created_at->format('d M, Y') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <!-- Updated route to movieblogs.edit -->
                                                <a href="{{ route('movieblogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                
                                                <!-- Updated form to movieblogs.destroy -->
                                                <form action="{{ route('movieblogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog post?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center p-4">No movie blogs found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="card-footer clearfix">
                            <div class="float-end">
                                {{ $blogs->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection