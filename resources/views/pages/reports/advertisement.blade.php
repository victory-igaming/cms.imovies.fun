@extends('layout.template')

@section('title', 'Report Advertisement | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Advertisement Analytics</h3>
                </div>

                <div class="col-sm-6 text-end">
                    <a href="{{ route('adds.create') }}" class="btn btn-primary btn-sm">
                        Add New
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            {{-- DAY WISE --}}
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Day Wise Advertisement Plays</h3>

                            <form method="GET" action="{{ route('reports.advertisement') }}">
                                <select name="date" class="form-select form-select-sm" onchange="this.form.submit()">
                                    @foreach ($availableDates as $date)
                                        <option value="{{ $date }}" {{ $selectedDate == $date ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>

                        <div class="card-body">
                            <canvas id="dailyAdChart" style="min-height:300px;height:300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOP 5 OVERALL --}}
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Top 5 Ads by Performance</h3>
                        </div>

                        <div class="card-body">
                            <canvas id="adChart" style="min-height:300px;height:300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MOVIE WISE --}}
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Ads Played Per Movie</h3>
                        </div>

                        <div class="card-body">
                            <canvas id="movieChart" style="min-height:300px;height:300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Detailed Report</h3>
                        </div>

                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Total Plays</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($advertisements as $add)
                                        <tr>
                                            <td>{{ $add->id }}</td>
                                            <td>{{ $add->title }}</td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $add->total_plays ?? 0 }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $add->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $add->status == 1 ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('adds.edit', $add->id) }}" class="btn btn-sm btn-outline-primary">
                                                    Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="p-3">
                                {{ $advertisements->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    new Chart(document.getElementById('dailyAdChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($dailyChartData->pluck('title')) !!},
            datasets: [{
                label: 'Plays on {{ \Carbon\Carbon::parse($selectedDate)->format("d M Y") }}',
                data: {!! json_encode($dailyChartData->pluck('total_plays')) !!},
                backgroundColor: 'rgba(255, 159, 64, 0.6)',
                borderColor: 'rgba(255, 159, 64, 1)',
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

    new Chart(document.getElementById('adChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData->pluck('title')) !!},
            datasets: [{
                label: 'Total Plays',
                data: {!! json_encode($chartData->pluck('total_plays')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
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

    new Chart(document.getElementById('movieChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($movieChartData->pluck('tmdb_id')) !!},
            datasets: [{
                label: 'Movie Ad Plays',
                data: {!! json_encode($movieChartData->pluck('total_plays')) !!},
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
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