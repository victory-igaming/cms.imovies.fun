@extends('layout.template')

@section('title', 'Dashboard | iMovies Control Panel')

@section('content')
<main class="app-main">
    <!-- Header remains the same... -->

    <div class="app-content">
        <div class="container-fluid">
            <!-- UPDATED INFO BOXES -->
            <div class="row">
                <!-- Movie Blogs -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3>{{ $totalBlogs ?? 0 }}</h3>
                            <p>Movie Blogs</p>
                        </div>
                        <i class="small-box-icon bi bi-journal-richtext"></i>
                        <a href="{{ route('movieblogs.index') }}" class="small-box-footer">View Blogs <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>

                <!-- Total Movies -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-info text-white">
                        <div class="inner">
                            <h3>{{ $totalMovies ?? 0 }}</h3>
                            <p>Total Movies</p>
                        </div>
                        <i class="small-box-icon bi bi-film"></i>
                        <a href="#" class="small-box-footer">Manage Movies <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>

                <!-- Total Actors -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-danger">
                        <div class="inner">
                            <h3>{{ $totalActors ?? 0 }}</h3>
                            <p>Total Actors</p>
                        </div>
                        <i class="small-box-icon bi bi-person-badge"></i>
                        <a href="#" class="small-box-footer">View Actors <i class="bi bi-arrow-right-circle"></i></a>
                    </div>
                </div>

                <!-- Registered Users -->
                <div class="col-lg-3 col-6">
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
                // Updated default order to include the new sync table
                //$layoutOrder = $admin->dashboard_order ?? ['blog_views_chart', 'ad_performance_map', 'movie_sync_list'];
                $layoutOrder = $admin->dashboard_order ?? ['movie_ratings_chart', 'blog_views_chart', 'ad_performance_map', 'movie_sync_list'];
            @endphp

            <!-- DRAGGABLE ROW -->
            <div class="row connectedSortable" id="dashboard-sortable-area">
                    @foreach($layoutOrder as $cardId)
                        @if($cardId == 'blog_views_chart')
                            @include('partials.dashboard.blog_chart') 
                        
                        @elseif($cardId == 'movie_ratings_chart')
                            @include('partials.dashboard.movie_ratings_chart') 

                        @elseif($cardId == 'ad_performance_map')
                            @include('partials.dashboard.ad_map') 

                        @elseif($cardId == 'movie_sync_list')
                            @include('partials.dashboard.movie_sync_list') 
                        @endif
                    @endforeach
                </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    const sortableArea = document.getElementById('dashboard-sortable-area');

    new Sortable(sortableArea, {
        animation: 150,
        handle: '.cursor-move',
        onEnd: function (evt) {
            // Note: I cleaned up your duplicate 'const newOrder' declaration here
            const newOrder = Array.from(sortableArea.querySelectorAll('.draggable-item'))
                                  .map(el => el.getAttribute('data-id'));

            fetch('{{ route("dashboard.updateOrder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ order: newOrder })
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) { console.error('Error:', response.status, data); return; }
                console.log('Order Updated:', data);
            })
            .catch(error => console.error('Network Error:', error));
        },
    });
</script>


@endsection