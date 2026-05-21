@extends('layouts.master')

@section('content')
    <div class="my-4 text-center">
        <h2 class="fw-bold text-uppercase text-warning">✨ Registrar Nueva Película</h2>
        <p class="text-secondary">Completa los campos para indexar una producción al catálogo.</p>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="movie-card p-4 rounded-3 shadow">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-light">Título de la Película</label>
                        <input type="text" class="form-control cinema-input" placeholder="Ej. Avatar">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-light">Director</label>
                        <input type="text" class="form-control cinema-input" placeholder="Ej. James Cameron">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-light">Sinopsis General</label>
                        <textarea class="form-control cinema-input" rows="4" placeholder="Escribe el resumen corto de la trama..."></textarea>
                    </div>
                    <div class="gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="/catalog" class="btn btn-cinema-dark fw-bold px-4 py-2">Cancelar</a>
                        <button type="button" class="btn btn-cinema-danger fw-bold px-4 py-2 shadow-sm">Guardar Película</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection