@extends('layouts.master')

@section('content')
    <div class="hero-cinema text-center rounded-3 p-5 mb-4 mt-3">
        <h1 class="fw-bold text-uppercase text-white tracking-wider display-5">🍿 VIDEOCLUB PREMIUM</h1>
        <p class="lead text-light opacity-75 mb-0">Sistema Integral de Gestión Cinematográfica en Laravel</p>
    </div>

    <div class="cinema-info-box p-4 mb-4 rounded-3 shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h2 class="fw-bold text-warning fs-4 mb-1">¡Bienvenido de vuelta, Ebert Ruiz!</h2>
            <p class="mb-0 text-secondary small">Rol: Administrador del Sistema | Entorno de Pruebas (UNT)</p>
        </div>
        <div>
            <span class="badge bg-success px-3 py-2 rounded-pill fw-bold">🟢 Servidor Activo</span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card p-4 rounded-3 shadow-sm border border-secondary text-center">
                <div class="fs-1 mb-2">🎞️</div>
                <h3 class="fs-2 fw-bold text-white mb-0">3</h3>
                <p class="text-secondary mb-0 small text-uppercase fw-semibold tracking-wide">Películas en Catálogo</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card p-4 rounded-3 shadow-sm border border-secondary text-center">
                <div class="fs-1 mb-2">🔄</div>
                <h3 class="fs-2 fw-bold text-danger mb-0">28</h3>
                <p class="text-secondary mb-0 small text-uppercase fw-semibold tracking-wide">Alquileres Activos</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card p-4 rounded-3 shadow-sm border border-secondary text-center">
                <div class="fs-1 mb-2">👥</div>
                <h3 class="fs-2 fw-bold text-warning mb-0">89</h3>
                <p class="text-secondary mb-0 small text-uppercase fw-semibold tracking-wide">Socios Registrados</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="stat-card p-4 rounded-3 border border-secondary">
                <h3 class="fs-5 fw-bold text-white mb-3 text-uppercase tracking-wider">⚡ Accesos Directos</h3>
                <div class="gap-3 d-flex flex-wrap">
                    <a href="/catalog" class="btn btn-cinema-danger fw-bold px-4 py-2">
                        🎬 Ver Cartelera
                    </a>
                    <a href="/catalog/create" class="btn btn-cinema-dark fw-bold px-4 py-2 border border-secondary">
                        ➕ Registrar Estreno
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection