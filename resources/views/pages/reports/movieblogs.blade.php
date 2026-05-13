@extends('layout.template')

@section('title', 'Movie Blog Reports | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Movie Blog Analytics</h3></div>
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
                            <h3 class="card-title">Top 5 Most Viewed Blogs</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="movieChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Summary Cards -->
                <div class="col-md-4">
                    <div class="info-box mb-3 text-bg-primary">
                        <span class="info-box-icon"><i class="bi bi-eye"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Highest Views</span>
                            <span class="info-box-number">{{ number_format($chartData->max('views') ?? 0) }}</span>
                        </div>
                    </div>
                    <div class="info-box mb-3 text-bg-success">
                        <span class="info-box-icon"><i class="bi bi-file-earmark-post"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Blogs Logged</span>
                            <span class="info-box-number">{{ $blogs->total() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Data Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Activity Report</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" onclick="window.print()">
                                    <i class="bi bi-printer"></i> Print Report
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover table-valign-middle">
                                <thead>
                                    <tr>
                                        <th>Movie Title</th>
                                        <th>Author</th>
                                        <th>Release Date</th>
                                        <th>Views</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($blogs as $blog)
                                    <tr>
                                        <td>
                                            <strong>{{ $blog->title }}</strong><br>
                                            <small class="text-muted">{{ $blog->genre }}</small>
                                        </td>
                                        <td>{{ $blog->author }}</td>
                                        <td>{{ $blog->release_date ? $blog->release_date->format('d M Y') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge text-bg-info">{{ number_format($blog->views ?? 0) }} views</span>
                                        </td>
                                        <td>
                                            @if($blog->status == 1)
                                                <span class="text-success"><i class="bi bi-check-circle-fill"></i> Published</span>
                                            @else
                                                <span class="text-secondary"><i class="bi bi-pause-circle"></i> Draft</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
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

<!-- Chart.js Logic -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('movieChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData->pluck('title')) !!},
            datasets: [{
                label: 'Views',
                data: {!! json_encode($chartData->pluck('views')) !!},
                backgroundColor: 'rgba(13, 110, 253, 0.5)',
                borderColor: 'rgb(13, 110, 253)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection