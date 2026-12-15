@extends('films.master')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <h1 class="h3">{{ $title }}</h1>
            @if (empty($counter))
                <p class="alert alert-warning mb-0">No se ha encontrado ninguna película.</p>
            @else
                <p class="display-4 text-primary mb-0">{{ $counter }}</p>
                <p class="text-muted mb-0">películas en el catálogo</p>
            @endif
        </div>
    </div>
@endsection
