@extends('layouts.master')

@section('content')
    <div class="my-4">
        <h2 class="fw-bold text-uppercase text-warning">🔍 Detalles de la Película</h2>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-10">
            <div class="movie-card p-5 rounded-3 shadow">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center fs-1 bg-dark rounded-3 py-5 mb-4 mb-md-0 border border-secondary shadow-inner">
                        🎬
                    </div>
                    <div class="col-md-9 ps-md-4">
                        <h2 class="fw-bold text-white mb-1">Película Seleccionada ID: <span class="text-warning">{{ $id }}</span></h2>
                        <h5 class="text-secondary mb-3">Género: Ciencia Ficción / Suspenso</h5>
                        <p class="text-light opacity-75 mb-4">
                            <strong>Sinopsis Oficial:</strong> Un experto en el arte de la apropiación, capaz de infiltrarse en los sueños de sus víctimas para extraer secretos del subconsciente durante el sueño, se ve envuelto en una misión de espionaje corporativo de alto riesgo.
                        </p>
                        
                        <div class="gap-2 d-md-flex mt-4">
                            <button type="button" class="btn btn-cinema-danger fw-bold px-4 py-2">Reservar / Alquilar</button>
                            <a href="/catalog/edit/{{ $id }}" class="btn btn-cinema-dark fw-bold px-4 py-2">✏️ Editar Ficha</a>
                            <a href="/catalog" class="btn btn-outline-secondary fw-bold px-4 py-2">Volver al Listado</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection