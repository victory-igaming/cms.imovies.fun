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
                // Fallback to default order if the admin has no saved preference
                $layoutOrder = $admin->dashboard_order ?? ['blog_views_chart', 'ad_performance_map'];
            @endphp
            <!-- DRAGGABLE ROW -->
            <div class="row connectedSortable" id="dashboard-sortable-area">
                @foreach($layoutOrder as $cardId)
                    @if($cardId == 'blog_views_chart')
                        @include('partials.dashboard.blog_chart')                   

                    @elseif($cardId == 'ad_performance_map')
                        @include('partials.dashboard.ad_map')                 
                     
                    @endif
                    <!-- Add other checks here -->
                @endforeach
            </div>

           
        </div>
    </div>
</main>
@endsection

@section('scripts')
<!-- Add SortableJS CDN if not already in your layout -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
   const sortableArea = document.getElementById('dashboard-sortable-area');

new Sortable(sortableArea, {
    animation: 150,
    handle: '.cursor-move',
    onEnd: function (evt) {
        // Get an array of data-id attributes in the new order
        const newOrder = Array.from(sortableArea.querySelectorAll('.draggable-item'))
                              .map(el => el.getAttribute('data-id'));
        console.log('Success newOrder :', newOrder);
        // Send to Laravel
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
    const isJson = response.headers.get('content-type')?.includes('application/json');
    const data = isJson ? await response.json() : null;

    if (!response.ok) {
        // This will tell you if it's a 419, 401, or 500 error
        console.error('Server Error:', response.status, data);
        return;
    }
    console.log('Success:', data);
})
.catch(error => console.error('Network Error:', error));
    },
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