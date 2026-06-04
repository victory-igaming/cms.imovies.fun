@extends('layout.template')

@section('title', 'Advertisement List | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Advertisement List</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="{{ route('adds.create') }}" class="btn btn-primary btn-sm">Add New</a>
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
                            <h3 class="card-title">All Advertisements</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">ID</th>
                                        <th>Title</th>
                                        <th>Video URL</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Order</th>
                                        <th style="width: 150px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($advertisements as $add)
                                    <tr class="align-middle">
                                        <td>{{ $add->id }}</td>
                                        <td><strong>{{ $add->title }}</strong></td>
                                        <td><small class="text-muted">{{ $add->videoUrl ?? 'N/A' }}</small></td>
                                        <td>{{ $add->duration }}</td>
                                        <td>
                                            @if($add->status == 1)
                                                <span class="badge text-bg-success">Active</span>
                                            @else
                                                <span class="badge text-bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $add->display_order }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('adds.edit', $add->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                
                                                <form action="{{ route('adds.destroy', $add->id) }}" method="POST" onsubmit="return confirm('Delete this ad?')">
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
                                        <td colspan="7" class="text-center">No advertisements found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="card-footer clearfix">
                            <div class="float-end">
                                {{ $advertisements->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection