@extends('layout.template')

@section('title', 'Movie List | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Movie Database</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="{{ route('movies.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add New Movie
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
                    <button type="button" class="btn-close" data-bs-alert="dismiss" aria-label="Close"></button>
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
                            <h3 class="card-title">Manage Movies</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">ID</th>
                                            <th>Poster</th>
                                            <th>Title & Rating</th>
                                            <th>Genre</th>
                                            <th>Runtime</th>
                                            <th>Status</th>
                                            <th style="width: 200px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($movies as $movie)
                                        <tr class="align-middle">
                                            <td>{{ $movie->id }}</td>
                                            <td>
                                                @php 
                                                    $tmdbBaseUrl = 'https://image.tmdb.org/t/p/w92';
                                                    $existsLocally = $movie->poster_path && Storage::disk('public')->exists($movie->poster_path);
                                                    $posterUrl = $existsLocally 
                                                        ? asset('storage/' . $movie->poster_path) 
                                                        : $tmdbBaseUrl . $movie->poster_path;
                                                @endphp
                                                <img src="{{ $posterUrl }}" alt="Poster" class="img-thumbnail" style="width: 45px; height: 65px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <strong>{{ $movie->title }}</strong><br>
                                                <small class="text-warning">
                                                    <i class="bi bi-star-fill"></i> {{ $movie->vote_average ?? 'N/A' }}
                                                </small>
                                            </td>
                                            <td>{{ $movie->genre ?? 'N/A' }}</td>
                                            <td>{{ $movie->runtime ?? '0' }} min</td>
                                            <td>
                                                <span class="badge {{ $movie->status == 1 ? 'text-bg-success' : 'text-bg-secondary' }}">
                                                    {{ $movie->status == 1 ? 'Public' : 'Private' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    {{-- Watch Button --}}
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-success" 
                                                            onclick="watchMovie('{{ addslashes($movie->title) }}', '{{ $movie->tmdb_id }}')"
                                                            title="Watch Movie">
                                                        <i class="bi bi-play-fill"></i>
                                                    </button>

                                                    <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    
                                                    <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" onsubmit="return confirm('Delete this movie permanentely?')">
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
                                            <td colspan="7" class="text-center p-4">No movies found in the database.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer clearfix">
                            <div class="float-end">
                                {{ $movies->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Watch Movie Modal -->
<div class="modal fade" id="watchMovieModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="watchMovieLabel">Movie Title</h5>
                <div class="ms-auto d-flex align-items-center">
                    <select id="playerSelector" class="form-select form-select-sm bg-secondary text-white border-0 me-3" style="width: auto;">
                        <!-- Options populated by JS -->
                    </select>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="stopVideo()"></button>
                </div>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="moviePlayer" src="" allowfullscreen frameborder="0" allow="autoplay; encrypted-media"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    /** 
     * 1. Register watchMovie globally immediately.
     * This prevents ReferenceErrors even if other scripts crash.
     */
    window.watchMovie = function(title, tmdbId) {
        if (!tmdbId || tmdbId === '') {
            alert("TMDB ID is missing for this movie.");
            return;
        }

        const modalElement = document.getElementById('watchMovieModal');
        const player = document.getElementById('moviePlayer');
        const selector = document.getElementById('playerSelector');
        const titleLabel = document.getElementById('watchMovieLabel');

        if (!modalElement || !player) return;

        titleLabel.innerText = "Watching: " + title;
        
        const sources = [
            { title: "VidLink", source: `https://vidlink.pro/movie/${tmdbId}?primaryColor=006fee` },
            { title: "VidSrc", source: `https://vidsrc.to/embed/movie/${tmdbId}` },
            { title: "SuperEmbed", source: `https://multiembed.mov/directstream.php?video_id=${tmdbId}&tmdb=1` }
        ];

        if (selector) {
            selector.innerHTML = '';
            sources.forEach(s => {
                let opt = document.createElement('option');
                opt.value = s.source;
                opt.innerText = s.title;
                selector.appendChild(opt);
            });
            selector.onchange = function() { player.src = this.value; };
        }

        player.src = sources[0].source;

        // Initialize and show modal
        let modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (!modalInstance) {
            modalInstance = new bootstrap.Modal(modalElement);
        }
        modalInstance.show();
    };

    window.stopVideo = function() {
        const player = document.getElementById('moviePlayer');
        if (player) player.src = "";
    };

    /** 
     * 2. Remove dashboard components that are crashing.
     * If these elements don't exist, ApexCharts will throw errors and stop JS execution.
     */
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('watchMovieModal');
        if (modalElement) {
            modalElement.addEventListener('hidden.bs.modal', window.stopVideo);
        }
        
        // Clean up: Disable any missing element scripts
        window.ApexCharts = null; 
        window.jsVectorMap = null;
    });
</script>
@endpush