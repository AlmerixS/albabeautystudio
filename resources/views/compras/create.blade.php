@extends('layouts.app')

@section('title', 'Nuevo viaje de compra')

@section('content')

<style>
    .compra-hero {
        background: linear-gradient(135deg, #eef6ff, #ffffff);
        border: 0;
        border-radius: 20px;
    }

    .compra-icono {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #dbeafe;
        color: #0d6efd;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
    }

    .compra-card {
        border: 0;
        border-radius: 18px;
    }

</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .compra-hero {
        background: linear-gradient(135deg, #212a34, #211f24);
    }

    [data-bs-theme="dark"] .compra-icono {
        background: #212934;
        color: #79a8ec;
    }
</style>

<div class="container my-4">

    {{-- Encabezado --}}
    <div class="card compra-hero shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center">
                <span class="compra-icono me-3">
                    <i class="fa-solid fa-plane-departure"></i>
                </span>

                <div>
                    <h2 class="mb-1">Nuevo viaje de compra</h2>
                    <p class="text-muted mb-0">
                        Registra el viaje y luego agrega los productos que compraste.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Errores --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <div class="d-flex gap-2">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>

                <div>
                    <strong>Revisa los siguientes campos:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="card compra-card shadow-sm">
        <div class="card-body p-3 p-md-4">

            <form action="{{ route('compras.store') }}" method="POST">
                @csrf

                @include('compras._formulario', ['valores' => $parametros])

                {{-- Acciones --}}
                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 border-top pt-3">
                    <a href="{{ route('compras.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i>
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        Guardar viaje y agregar productos
                        <i class="fa-solid fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

@endsection