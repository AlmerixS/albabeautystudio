@extends('layouts.app')

@section('title', 'Clientes deshabilitados')

@section('content')

<style>
    .deshabilitados-hero {
        background: linear-gradient(135deg, #ffffff, #fdf5f8);
        border: 1px solid #f1dce3;
        border-radius: 20px;
        overflow: hidden;
    }

    .deshabilitados-icono {
        width: 58px;
        height: 58px;
        background: #fbf0ef;
        color: #b05450;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .cliente-deshabilitado-card {
        border: 0;
        border-left: 4px solid #e3b5b2;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
        height: 100%;
    }

    .cliente-deshabilitado-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .8rem 1.5rem rgba(0, 0, 0, .10) !important;
    }

    .cliente-deshabilitado-card .card-header {
        background: linear-gradient(135deg, #fdf5f8, #ffffff);
        border-bottom: 1px solid #f1dce3;
    }

    .cliente-avatar-deshabilitado {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #fbf0ef;
        color: #b05450;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .cliente-datos-deshabilitado {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px;
    }

    .cliente-datos-deshabilitado p:last-child {
        margin-bottom: 0;
    }

</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .deshabilitados-hero {
        background: linear-gradient(135deg, #211f24, #342128);
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .deshabilitados-icono {
        background: #342221;
        color: #cf9896;
    }

    [data-bs-theme="dark"] .cliente-deshabilitado-card .card-header {
        background: linear-gradient(135deg, #342128, #211f24);
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .cliente-avatar-deshabilitado {
        background: #342221;
        color: #cf9896;
    }

    [data-bs-theme="dark"] .cliente-datos-deshabilitado {
        background: #16181a;
    }
</style>

@php
    $clientesDeshabilitados = $veractivas->where('Estado', 'Deshabilitado');
@endphp

<div class="container my-4">

    {{-- Encabezado --}}
    <div class="card deshabilitados-hero shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <span class="deshabilitados-icono me-3">
                            <i class="fa-solid fa-user-slash"></i>
                        </span>

                        <div>
                            <h2 class="mb-1">Clientes deshabilitados</h2>
                            <p class="text-muted mb-0">
                                Activa nuevamente a los clientes que podrán recibir nuevas citas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-primary">
                        <i class="fa-solid fa-users me-1"></i>
                        Clientes activos
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Contador --}}
    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center gap-2 mb-4">
        <i class="fa-solid fa-circle-info fs-5"></i>

        <span>
            Hay <strong>{{ $clientesDeshabilitados->count() }}</strong>
            cliente(s) deshabilitado(s).
        </span>
    </div>

    {{-- Listado --}}
    <div class="row">
        @forelse($clientesDeshabilitados as $clientere)

            <div class="col-12 col-md-6 col-xl-4 mb-4">
                <div class="card cliente-deshabilitado-card shadow-sm">

                    <div class="card-header p-3">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="cliente-avatar-deshabilitado">
                                    <i class="fa-solid fa-user"></i>
                                </span>

                                <div>
                                    <h5 class="mb-0 fw-bold">
                                        {{ $clientere->nombre }} {{ $clientere->apellido }}
                                    </h5>
                                    <small class="text-muted">
                                        Cliente registrado
                                    </small>
                                </div>
                            </div>

                            <span class="estado estado-inactivo">
                                <i class="fa-solid fa-ban me-1"></i>
                                Deshabilitado
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-3">

                        <div class="cliente-datos-deshabilitado mb-3">
                            <p class="mb-2">
                                <i class="fa-solid fa-id-card text-primary me-2"></i>
                                <span class="text-muted">DNI:</span>
                                <strong>{{ $clientere->dni }}</strong>
                            </p>

                            <p class="mb-2">
                                <i class="fa-solid fa-phone text-primary me-2"></i>
                                <span class="text-muted">Teléfono:</span>
                                <strong>{{ $clientere->telefono }}</strong>
                            </p>

                            <p>
                                <i class="fa-solid fa-venus-mars text-secondary me-2"></i>
                                <span class="text-muted">Sexo:</span>
                                <strong>{{ $clientere->sexo }}</strong>
                            </p>
                        </div>

                        <form action="{{ route('clientes.activar', $clientere->id) }}"
                              method="POST"
                              class="form-activar-cliente">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa-solid fa-user-check me-1"></i>
                                Activar cliente
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-user-check text-success fs-1 mb-3"></i>

                        <h4>No hay clientes deshabilitados</h4>
                        <p class="text-muted mb-0">
                            Todos tus clientes están activos actualmente.
                        </p>
                    </div>
                </div>
            </div>

        @endforelse
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.form-activar-cliente').forEach(form => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: '¿Activar cliente?',
                text: 'El cliente volverá a estar disponible para registrar nuevas citas.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, activar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

@endsection