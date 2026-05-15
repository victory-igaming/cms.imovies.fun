@extends('layout.template')

@section('title', 'Movie & Cast Reports | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Movie Database Analytics</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            
            <!-- Statistics Chart Section -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Top Rated Movies (TMDB Score)</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="movieRatingsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Summary Cards -->
                <div class="col-md-4">
                    <div class="info-box mb-3 text-bg-primary">
                        <span class="info-box-icon"><i class="bi bi-film"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Movies</span>
                            <span class="info-box-number">{{ number_format($totalMovies) }}</span>
                        </div>
                    </div>
                    <div class="info-box mb-3 text-bg-success">
                        <span class="info-box-icon"><i class="bi bi-people"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Actors Synced</span>
                            <span class="info-box-number">{{ number_format($totalActors) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Data Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-transparent">
                            <h3 class="card-title">Database Content Report</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover table-valign-middle">
                                <thead>
                                    <tr>
                                        <th>Poster</th>
                                        <th>Movie Title</th>
                                        <th>Rating</th>
                                        <th>Cast Count</th>
                                        <th>Sync Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($movies as $movie)
                                    <tr>
                                        <td style="width: 50px;">
                                            <img src="https://image.tmdb.org/t/p/w92{{ $movie->poster_path }}" alt="Poster" class="img-thumbnail" style="height: 60px;">
                                        </td>
                                        <td>
                                            <strong>{{ $movie->title }}</strong><br>
                                            <small class="text-muted">ID: {{ $movie->tmdb_id }}</small>
                                        </td>
                                        <td>
                                            <span class="badge text-bg-warning"><i class="bi bi-star-fill"></i> {{ $movie->vote_average }}</span>
                                        </td>
                                        <td>
                                            <span class="badge text-bg-info">{{ $movie->actors_count }} Actors</span>
                                        </td>
                                        <td>{{ $movie->updated_at->format('d M Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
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

<!-- Chart.js Logic -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('movieRatingsChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($topMovies->pluck('title')) !!},
            datasets: [{
                label: 'TMDB Rating',
                data: {!! json_encode($topMovies->pluck('vote_average')) !!},
                backgroundColor: 'rgba(255, 193, 7, 0.6)',
                borderColor: 'rgb(255, 193, 7)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y', // Makes it a horizontal bar chart
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { min: 0, max: 10 }
            }
        }
    });
</script>
@endsection