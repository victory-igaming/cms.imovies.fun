<div class="col-lg-12 draggable-item" data-id="movie_ratings_chart">
    <div class="card mb-4 card-outline card-primary">
        <div class="card-header cursor-move">
            <h3 class="card-title">Top Rated Movies (TMDB Score)</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <canvas id="movieRatingsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
                <div class="col-md-4">
                    <div class="info-box mb-3 text-bg-primary">
                        <span class="info-box-icon"><i class="bi bi-film"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Movies</span>
                            <span class="info-box-number">{{ number_format($totalMovies ?? 0) }}</span>
                        </div>
                    </div>
                    <div class="info-box mb-3 text-bg-success">
                        <span class="info-box-icon"><i class="bi bi-people"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Actors Synced</span>
                            <span class="info-box-number">{{ number_format($totalActors ?? 0) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
</script>