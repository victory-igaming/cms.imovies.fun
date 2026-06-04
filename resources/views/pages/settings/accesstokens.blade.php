@extends('layout.template')

@section('title', 'Personal Access Tokens | iMovies Control Panel')

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Personal Access Tokens</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @elseif (session('danger'))            
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('danger') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4 card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Active API Connection Tokens</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 60px">ID</th>
                                            <th>Token Name / Device</th>
                                            <th>Owner Type</th>
                                            <th>Owner ID</th>
                                            <th>Abilities</th>
                                            <th>Last Used At</th>
                                            <th>Created At</th>
                                            <th style="width: 100px" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($tokens as $token)
                                        <tr class="align-middle">
                                            <td>{{ $token->id }}</td>
                                            <td>
                                                <span class="fw-bold text-primary">{{ $token->name }}</span>
                                            </td>
                                            <td>
                                                <small class="badge bg-secondary">
                                                    {{ class_basename($token->tokenable_type) }}
                                                </small>
                                            </td>
                                            <td>{{ $token->tokenable_id }}</td>
                                            <td>
                                                @if(in_array('*', $token->abilities ?? []))
                                                    <span class="badge bg-success">Full Access (*)</span>
                                                @else
                                                    <code>{{ json_encode($token->abilities) }}</code>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $token->last_used_at ? $token->last_used_at->diffForHumans() : 'Never Used' }}
                                            </td>
                                            <td>{{ $token->created_at->format('d M, Y H:i') }}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center align-items-center gap-2">
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-primary copy-token-btn" 
                                                            data-token="{{ $plainTextToken ?? 'TOKEN_STRING_HERE' }}" 
                                                            title="Copy Token to Clipboard">
                                                        <i class="bi bi-clipboard me-1"></i> <span class="btn-text">Copy</span>
                                                    </button>

                                                    <form action="{{ route('settings.tokensdestroy', $token->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to revoke this access token? External applications using it will immediately lose API connectivity.')" class="m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Revoke Token">
                                                            <i class="bi bi-shield-x me-1"></i> Revoke
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="bi bi-key-fill display-6 d-block mb-2 text-warning"></i>
                                                No active personal access tokens generated yet.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if($tokens->hasPages())
                        <div class="card-footer clearfix">
                            <div class="float-end">
                                {{ $tokens->links() }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Listen for clicks on any button with the .copy-token-btn class
    document.querySelectorAll('.copy-token-btn').forEach(button => {
        button.addEventListener('click', async function () {
            const tokenValue = this.getAttribute('data-token');
            const icon = this.querySelector('i');
            const textSpan = this.querySelector('.btn-text');
            
            if (!tokenValue) {
                alert('No token value found to copy!');
                return;
            }

            try {
                // Use the modern Clipboard API
                await navigator.clipboard.writeText(tokenValue);
                
                // Visual feedback: Change to success state
                this.classList.replace('btn-outline-primary', 'btn-success');
                this.classList.add('text-white');
                icon.classList.replace('bi-clipboard', 'bi-check-lg');
                textSpan.textContent = 'Copied!';
                
                // Reset button back to normal after 2 seconds
                setTimeout(() => {
                    this.classList.replace('btn-success', 'btn-outline-primary');
                    this.classList.remove('text-white');
                    icon.classList.replace('bi-check-lg', 'bi-clipboard');
                    textSpan.textContent = 'Copy';
                }, 2000);

            } catch (err) {
                console.error('Failed to copy token: ', err);
                alert('Could not copy token. Please select and copy it manually.');
            }
        });
    });
});
</script>

@endsection