@extends('layout.template')

@section('title', 'Sponsored Advertisements | iMovies')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold">Sponsored Advertisements</h3>
                    <small class="text-muted">Manage sidebar sponsor cards shown on the Next.js website.</small>
                </div>

                <a href="{{ route('sponsor.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Sponsor Ad
                </a>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">All Sponsored Ads</h5>
                </div>

                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Preview</th>
                                <th>Title</th>
                                <th>Target URL</th>
                                <th>Status</th>
                                <th>Order</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($sponsors as $sponsor)
                                <tr>
                                    <td>{{ $sponsor->id }}</td>

                                    <td style="width: 220px;">
                                        <div style="
                                            border-radius: 18px;
                                            padding: 14px;
                                            color: white;
                                            background: linear-gradient(135deg, {{ $sponsor->gradient_from }}, {{ $sponsor->gradient_to }});
                                            min-height: 90px;
                                            position: relative;
                                            overflow: hidden;
                                        ">
                                            @if($sponsor->image_url)
                                                <img src="{{ $sponsor->image_url }}"
                                                     style="position:absolute; right:0; top:0; width:85px; height:100%; object-fit:cover; opacity:.35;">
                                            @endif

                                            <div style="position:relative; z-index:2;">
                                                @if($sponsor->badge_text)
                                                    <span class="badge bg-light text-dark mb-2">{{ $sponsor->badge_text }}</span>
                                                @endif

                                                <div class="fw-bold">{{ $sponsor->title }}</div>
                                                <small>{{ $sponsor->subtitle }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <strong>{{ $sponsor->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $sponsor->subtitle ?? 'No subtitle' }}</small>
                                    </td>

                                    <td>
                                        @if($sponsor->target_url)
                                            <a href="{{ $sponsor->target_url }}" target="_blank" class="text-decoration-none">
                                                {{ Str::limit($sponsor->target_url, 40) }}
                                            </a>
                                        @else
                                            <span class="text-muted">No URL</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($sponsor->status)
                                            <span class="badge text-bg-success">Active</span>
                                        @else
                                            <span class="badge text-bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    <td>{{ $sponsor->display_order }}</td>

                                    <td class="text-end">
                                        <div class="btn-group">
                                            <a href="{{ route('sponsor.edit', $sponsor->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('sponsor.destroy', $sponsor->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this sponsored ad?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        No sponsored advertisements found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white">
                    <div class="float-end">
                        {{ $sponsors->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>
@endsection