@extends('layout.template')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Movie DB Updates
            </h3>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <p>
                Click the button below to sync all movie data from TMDB.
            </p>

            <form method="POST" action="{{ route('settings.moviesupdate.run') }}">
                @csrf

                <button type="submit" class="btn btn-primary">
                    Run Movie DB Update Now
                </button>
            </form>

        </div>
    </div>

</div>
@endsection