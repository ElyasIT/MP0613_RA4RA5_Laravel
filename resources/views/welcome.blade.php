@extends('films.master')

@section('content')
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Lista de películas</h2>
                </div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action" href="/filmout/oldFilms">Películas antiguas</a>
                    <a class="list-group-item list-group-item-action" href="/filmout/newFilms">Películas nuevas</a>
                    <a class="list-group-item list-group-item-action" href="/filmout/films">Todas las películas</a>
                    <a class="list-group-item list-group-item-action" href="/filmout/filmsByYear">Películas por año</a>
                    <a class="list-group-item list-group-item-action" href="/filmout/filmsByGenre">Películas por género</a>
                    <a class="list-group-item list-group-item-action" href="/filmout/sortFilmsYear">Ordenadas por año</a>
                    <a class="list-group-item list-group-item-action" href="/filmout/countFilms">Contador de películas</a>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Añadir película</h2>
                </div>
                <div class="card-body">
                    @if (!empty($error))
                        <div class="alert alert-danger">{{ $error }}</div>
                    @endif

                    <form method="POST" action="{{ route('film') }}">
                        {{ csrf_field() }}

                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Ice Age">
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="year">Año</label>
                                <input type="number" class="form-control" id="year" name="year" placeholder="2014">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="genre">Género</label>
                                <select class="form-control" id="genre" name="genre">
                                    <option value="">Selecciona un género</option>
                                    <option value="Accion">Acción</option>
                                    <option value="Comedia">Comedia</option>
                                    <option value="Drama">Drama</option>
                                    <option value="Ciencia Ficcion">Ciencia Ficción</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="country">País</label>
                                <input type="text" class="form-control" id="country" name="country" placeholder="España">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="duration">Duración</label>
                                <input type="number" class="form-control" id="duration" name="duration" placeholder="120">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="url">Imagen URL</label>
                            <input type="text" class="form-control" id="url" name="url">
                        </div>

                        <button type="submit" class="btn btn-dark">Añadir película</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
