<div class="col-lg-12 draggable-item" data-id="movie_sync_list">
    <div class="card mb-4">
        <div class="card-header cursor-move">
            <h3 class="card-title">Recent Cast Syncs (Movie-Actor Links)</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead>
                    <tr>
                        <th>Movie Title</th>
                        <th>Actor Name</th>
                        <th>Character</th>
                        <th>Synced At</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Fetch latest 10 relationship entries
                        $recentSyncs = \App\Models\Movie::with(['actors' => function($q) {
                            $q->latest('pivot_created_at')->take(1);
                        }])->latest('updated_at')->take(10)->get();
                    @endphp
                    @foreach($recentSyncs as $movie)
                        @foreach($movie->actors as $actor)
                        <tr>
                            <td><strong>{{ $movie->title }}</strong></td>
                            <td>{{ $actor->name }}</td>
                            <td><span class="badge bg-secondary">{{ $actor->pivot->character_name }}</span></td>
                            <td>{{ $actor->pivot->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer text-center">
            <span class="text-muted small">Showing the latest relationship entries from the movie_actor table.</span>
        </div>
    </div>
</div>