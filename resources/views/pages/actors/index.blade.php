@extends('layout.template')

@section('title', 'Actor List | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Actor Database</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="{{ route('actors.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus-fill me-1"></i> Add New Actor
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @elseif (session('danger'))            
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('danger') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Manage Actors</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">ID</th>
                                            <th>Profile</th>
                                            <th>Name & TMDB ID</th>
                                            <th>Born</th>
                                            <th>Place of Birth</th>
                                            <th style="width: 150px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($actors as $actor)
                                        <tr class="align-middle">
                                            <td>{{ $actor->id }}</td>
                                            <td>
                                                @php 
                                                    $tmdbBaseUrl = 'https://image.tmdb.org/t/p/w92';
                                                    $existsLocally = $actor->profile_path && Storage::disk('public')->exists($actor->profile_path);
                                                    $profileUrl = $existsLocally 
                                                        ? asset('storage/' . $actor->profile_path) 
                                                        : ($actor->profile_path ? $tmdbBaseUrl . $actor->profile_path : asset('images/default-avatar.png'));
                                                @endphp
                                                <img src="{{ $profileUrl }}" alt="Profile" class="img-thumbnail" style="width: 45px; height: 65px; object-fit: cover; border-radius: 4px;">
                                            </td>
                                            <td>
                                                <strong>{{ $actor->name }}</strong><br>
                                                <small class="text-muted">
                                                    TMDB ID: {{ $actor->tmdb_id ?? 'Manual Entry' }}
                                                </small>
                                            </td>
                                            <td>{{ $actor->birthday ? \Carbon\Carbon::parse($actor->birthday)->format('M d, Y') : 'N/A' }}</td>
                                            <td>{{ $actor->place_of_birth ?? 'N/A' }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('actors.edit', $actor->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Actor Profile">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    
                                                    <form action="{{ route('actors.destroy', $actor->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this actor permanently from your records?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center p-4 text-muted">No performers or actors found in your records.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer clearfix">
                            <div class="float-end">
                                {{ $actors->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Clear conflicting metrics engines safely if not in view
        window.ApexCharts = null; 
        window.jsVectorMap = null;
    });
</script>
@endpush