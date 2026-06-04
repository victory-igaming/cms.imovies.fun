@extends('layout.template')

@section('title', 'Report Advertisement | iMovies')

@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Monthly Advertisement Analytics</h3>
                    </div>
                    <div class="col-sm-6 text-end">
                        <a href="{{ route('adds.create') }}" class="btn btn-primary btn-sm">Add New</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <!-- Analytics Row -->
                <div class="row mb-4">
                    <!-- Chart 1: Performance by plays -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">This Month: Total Plays</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyPlaysChart"
                                    style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Chart 2: Performance by watch time duration -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">This Month: Watch Time (Minutes)</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyDurationChart"
                                    style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Row -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Detailed Monthly Breakdown</h3>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Ad ID</th>
                                            <th>Advertisement Title</th>
                                            <th>Total Views (This Month)</th>
                                            <th>Total Watch Duration</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($report as $stat)
                                            <tr>
                                                <td>{{ $stat->advertisement_id }}</td>
                                                <td>{{ $stat->advertisement->title ?? 'N/A' }}</td>
                                                <td><span
                                                        class="badge bg-info">{{ number_format($stat->total_plays) }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success">
                                                        {{ $stat->total_seconds >= 60 ? round($stat->total_seconds / 60, 1) . ' mins' : $stat->total_seconds . ' secs' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($stat->advertisement)
                                                        <a href="{{ route('adds.edit', $stat->advertisement_id) }}"
                                                            class="btn btn-sm btn-outline-primary">Edit Ad</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">No tracking stats
                                                    recorded for this calendar month.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Movie-wise Advertisement Performance -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card card-outline card-success">
                            <div class="card-header">
                                <h3 class="card-title">Ads Played per Movie</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                        <i class="bi bi-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Movie Title</th>
                                            <th>Advertisement Name</th>
                                            <th class="text-center">Times Played in this Movie</th>
                                            <th class="text-center">Last Play Date Time</th>
                                            <th class="text-center">Total Watch Time</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($movieReport as $mStat)
                                            <tr>
                                                <td>
                                                    @if (!empty($mStat->movie_title))
                                                        <strong>{{ $mStat->movie_title }}</strong>
                                                    @else
                                                        <strong class="text-danger">Unsynced Movie (TMDB)</strong>
                                                    @endif

                                                    <small class="text-muted d-block">
                                                        TMDB ID: {{ $mStat->tmdb_id }}
                                                    </small>
                                                </td>

                                                <td>
                                                    {{ $mStat->advertisement->title ?? 'N/A' }}
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge rounded-pill bg-primary">
                                                        {{ $mStat->total_plays }} times
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    @if ($mStat->latest_played_at)
                                                        <span class="badge bg-dark">
                                                            {{ \Carbon\Carbon::parse($mStat->latest_played_at)->format('Y-m-d H:i:s') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>

                                                <td class="text-center">
                                                    {{ floor($mStat->total_seconds / 60) }}m
                                                    {{ $mStat->total_seconds % 60 }}s
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    No movie-specific ad data found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </main>

    <!-- Load Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Extract dataset arrays cleanly from our mapped collections
        const labels = {!! json_encode($chartData->pluck('title')) !!};
        const playsData = {!! json_encode($chartData->pluck('total_plays')) !!};

        // Convert seconds to minutes on the fly for better charting
        const secondsData = {!! json_encode($chartData->pluck('total_seconds')) !!};
        const minutesData = secondsData.map(seconds => (seconds / 60).toFixed(1));

        // 1. Render Monthly Plays Graph
        const ctxPlays = document.getElementById('monthlyPlaysChart').getContext('2d');
        new Chart(ctxPlays, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Plays',
                    data: playsData,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // 2. Render Monthly Watch Duration Graph
        const ctxDuration = document.getElementById('monthlyDurationChart').getContext('2d');
        new Chart(ctxDuration, {
            type: 'line', // Line format looks excellent alongside bar format summaries
            data: {
                labels: labels,
                datasets: [{
                    label: 'Watch Duration (Minutes)',
                    data: minutesData,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
