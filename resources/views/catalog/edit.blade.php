@extends('layouts.master')

@section('content')
    <div class="my-4 text-center">
        <h2 class="fw-bold text-uppercase text-warning">✏️ Modificar Ficha de Película</h2>
        <p class="text-secondary">Estás editando los metadatos del film con ID: <strong class="text-white">{{ $id }}</strong></p>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="movie-card p-4 rounded-3 shadow">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-light">Título de la Película</label>
                        <input type="text" class="form-control cinema-input" value="Inception">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-light">Director</label>
                        <input type="text" class="form-control cinema-input" value="Christopher Nolan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-light">Sinopsis General</label>
                        <textarea class="form-control cinema-input" rows="4">Un experto en el arte de la apropiación, capaz de infiltrarse en los sueños de sus víctimas para extraer secretos del subconsciente durante el sueño...</textarea>
                    </div>
                    <div class="gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="/catalog/show/{{ $id }}" class="btn btn-cinema-dark fw-bold px-4 py-2">Descartar</a>
                        <button type="button" class="btn btn-cinema-danger fw-bold px-4 py-2 shadow-sm">Actualizar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection