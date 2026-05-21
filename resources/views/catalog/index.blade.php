@extends('layouts.master')

@section('content')
    <div class="my-4 text-center">
        <h2 class="fw-bold text-uppercase text-warning">🎞️ Cartelera de Películas</h2>
        <p class="text-secondary">Explora las películas disponibles para alquiler inmediato.</p>
    </div>

    <div class="container-fluid mb-5">
        <div class="row g-4">
            <div class="col-md-4 col-sm-6">
                <div class="movie-card p-4 h-100 rounded-3 text-center">
                    <div class="fs-1 mb-2">🛸</div>
                    <h3 class="fs-5 fw-bold text-white mb-1">Inception</h3>
                    <p class="text-secondary small mb-3">Director: Christopher Nolan</p>
                    <span class="badge badge-available mb-3 px-3 py-2 rounded-pill">Disponible</span>
                    <div class="d-grid mt-2">
                        <a href="/catalog/show/1" class="btn btn-cinema-danger btn-sm fw-bold py-2 shadow-sm">Ver Ficha Técnica</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="movie-card p-4 h-100 rounded-3 text-center">
                    <div class="fs-1 mb-2">🌌</div>
                    <h3 class="fs-5 fw-bold text-white mb-1">Interstellar</h3>
                    <p class="text-secondary small mb-3">Director: Christopher Nolan</p>
                    <span class="badge badge-rented mb-3 px-3 py-2 rounded-pill">Alquilada</span>
                    <div class="d-grid mt-2">
                        <a href="/catalog/show/2" class="btn btn-cinema-danger btn-sm fw-bold py-2 shadow-sm">Ver Ficha Técnica</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="movie-card p-4 h-100 rounded-3 text-center">
                    <div class="fs-1 mb-2">🦇</div>
                    <h3 class="fs-5 fw-bold text-white mb-1">The Dark Knight</h3>
                    <p class="text-secondary small mb-3">Director: Christopher Nolan</p>
                    <span class="badge badge-available mb-3 px-3 py-2 rounded-pill">Disponible</span>
                    <div class="d-grid mt-2">
                        <a href="/catalog/show/3" class="btn btn-cinema-danger btn-sm fw-bold py-2 shadow-sm">Ver Ficha Técnica</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection