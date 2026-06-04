@extends('layout.template')

@section('title', 'Dashboard | iMovies Control Panel')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <!-- INFO BOXES -->
            <div class="row">
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3>{{ $totalBlogs ?? 0 }}</h3>
                            <p>Movie Blogs</p>
                        </div>
                        <i class="small-box-icon bi bi-journal-richtext"></i>
                        <a href="{{ route('movieblogs.index') }}" class="small-box-footer">View Blogs <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3>{{ $activeAds ?? 0 }}</h3>
                            <p>Active Advertisements</p>
                        </div>
                        <i class="small-box-icon bi bi-megaphone"></i>
                        <a href="#" class="small-box-footer">Manage Ads <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3>{{ $totalUsers ?? 0 }}</h3>
                            <p>Registered Users</p>
                        </div>
                        <i class="small-box-icon bi bi-people-fill"></i>
                        <a href="#" class="small-box-footer">User Info <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>
            @php
                // Default order if user hasn't customized yet
                $layoutOrder = auth()->user()->dashboard_order ?? ['blog_views_chart', 'user_info_table', 'ad_performance_map'];
            @endphp
            <!-- DRAGGABLE ROW -->
            <div class="row connectedSortable" id="dashboard-sortable-area">
                
                <!-- MOVIE BLOGS CHART -->
                <div class="col-lg-7 draggable-item">
                    
                  <div class="card mb-4 card-outline card-primary">
                        <div class="card-header cursor-move">
                            <h3 class="card-title"><i class="bi bi-grip-vertical me-2"></i>Blog View Trends</h3>
                        </div>
                        <div class="card-body">
                            <div id="revenue-chart"></div>
                        </div>
                    </div>

                    <!-- USER INFO TABLE -->
                    <div class="card mb-4 draggable-item">
                        <div class="card-header cursor-move">
                            <h3 class="card-title"><i class="bi bi-grip-vertical me-2"></i>Latest User Information</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Status</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Replace with your loop -->
                                    <tr>
                                        <td>John Doe</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>2 mins ago</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ADVERTISEMENTS COLUMN -->
                <div class="col-lg-5 draggable-item">
                    <div class="card mb-4 text-white bg-primary bg-gradient draggable-item">
                        <div class="card-header border-0 cursor-move">
                            <h3 class="card-title"><i class="bi bi-grip-vertical me-2"></i>Ad Performance Map</h3>
                        </div>
                        <div class="card-body">
                            <div id="world-map" style="height: 220px"></div>
                        </div>
                    </div>

                    <div class="card mb-4 draggable-item">
                        <div class="card-header cursor-move">
                            <h3 class="card-title"><i class="bi bi-grip-vertical me-2"></i>Recent Advertisements</h3>
                        </div>
                        <div class="card-body">
                            <!-- Ad list content -->
                            <p class="text-muted">No active campaigns currently.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<!-- Add SortableJS CDN if not already in your layout -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var sortable = new Sortable(document.getElementById('dashboard-sortable-area'), {
            animation: 150,
            handle: '.cursor-move',
            onEnd: function (evt) {
                var order = [];
                // Get an array of data-id attributes in the new order
        const newOrder = Array.from(sortableArea.querySelectorAll('.draggable-item'))
                              .map(el => el.getAttribute('data-id'));

              // Send to Laravel
              fetch('{{ route("dashboard.updateOrder") }}', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': '{{ csrf_token() }}'
                  },
                  body: JSON.stringify({ order: newOrder })
              })
              .then(response => response.json())
              .then(data => console.log('Order saved!'))
              .catch(error => console.error('Error:', error)); 
            }
        });
    });
</script>

<style>
    .cursor-move {
        cursor: move; /* Shows the move cursor over the card headers */
    }
    .draggable-item {
        transition: transform 0.2s;
    }
</style>
@endsection