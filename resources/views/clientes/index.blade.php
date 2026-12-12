@extends('layouts.app')

@section('title', 'Clientes')

@section('content')

<style>
    .clientes-hero {
        background: linear-gradient(135deg, #ffffff, #fdf5f8);
        border: 1px solid #f1dce3;
        border-radius: 20px;
        overflow: hidden;
    }

    .clientes-icono {
        width: 58px;
        height: 58px;
        background: #f8dde7;
        color: #c94775;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .clientes-panel {
        border: 0;
        border-radius: 16px;
    }

    .cliente-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
        height: 100%;
    }

    .cliente-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .8rem 1.5rem rgba(0, 0, 0, .10) !important;
    }

    .cliente-card .card-header {
        background: linear-gradient(135deg, #fdf5f8, #ffffff);
        border-bottom: 1px solid #f1dce3;
    }

    .cliente-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #f8dde7;
        color: #c94775;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .cliente-datos {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px;
    }

    .cliente-datos p:last-child {
        margin-bottom: 0;
    }

    .acciones-cliente .btn {
        border-radius: 8px;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .clientes-hero {
        background: linear-gradient(135deg, #211f24, #342128);
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .clientes-icono {
        background: #342128;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .cliente-card .card-header {
        background: linear-gradient(135deg, #342128, #211f24);
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .cliente-avatar {
        background: #342128;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .cliente-datos {
        background: #16181a;
    }
</style>

@php
    $clientesActivos = $clientes->where('Estado', 'Activo');
@endphp

<div class="container my-4">

    {{-- Encabezado --}}
    <div class="card clientes-hero shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <span class="clientes-icono me-3">
                            <i class="fa-solid fa-users"></i>
                        </span>

                        <div>
                            <h2 class="mb-1">Gestión de clientes</h2>
                            <p class="text-muted mb-0">
                                Administra tus clientes registrados y crea nuevas citas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <a href="{{ route('clientes.create') }}" class="btn btn-primary px-4">
                        <i class="fa-solid fa-user-plus me-1"></i>
                        Nuevo cliente
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Buscador --}}
    <div class="card clientes-panel shadow-sm mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <label for="buscarCliente" class="form-label fw-semibold">
                        <i class="fa-solid fa-magnifying-glass text-primary me-1"></i>
                        Buscar cliente
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fa-solid fa-search text-muted"></i>
                        </span>

                        <input type="text"
                               id="buscarCliente"
                               class="form-control"
                               placeholder="Busca por nombre, apellido, DNI o teléfono">
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <p class="text-muted mb-2">Clientes activos</p>
                    <h3 class="text-primary mb-0" id="contadorClientes">
                        {{ $clientesActivos->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Clientes --}}
    <div class="row" id="listaClientes">
        @forelse($clientesActivos as $clientere)

            @php
                $nombreCompleto = $clientere->nombre . ' ' . $clientere->apellido;
                $textoBusqueda = $nombreCompleto . ' ' . $clientere->dni . ' ' . $clientere->telefono;
                $telefonoWhatsApp = preg_replace('/[^0-9]/', '', $clientere->telefono);
            @endphp

            <div class="col-12 col-md-6 col-xl-4 mb-4 cliente-item"
                 data-buscar="{{ $textoBusqueda }}">

                <div class="card cliente-card shadow-sm">
                    <div class="card-header p-3">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="cliente-avatar">
                                    <i class="fa-solid fa-user"></i>
                                </span>

                                <div>
                                    <h5 class="mb-0 fw-bold">{{ $nombreCompleto }}</h5>
                                    <small class="text-muted">
                                        {{ $clientere->citas_activas }} {{ $clientere->citas_activas == 1 ? 'cita' : 'citas' }}
                                    </small>
                                </div>
                            </div>

                            @if($clientere->debe > 0)
                                <a href="{{ route('citas.historial', ['cliente' => $clientere->id, 'pestana' => 'realizadas']) }}"
                                   class="estado estado-cancelada text-decoration-none" title="Saldo pendiente de citas que ya pasaron">
                                    Debe L. {{ number_format($clientere->debe, 2) }}
                                </a>
                            @else
                                <span class="estado estado-activo">
                                    <i class="fa-solid fa-circle-check me-1"></i>
                                    Activo
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-3 d-flex flex-column">

                        <div class="cliente-datos mb-3">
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

                        <div class="mt-auto">
                            <div class="d-flex flex-wrap gap-2 acciones-cliente">

                                <a href="{{ route('clientes.edit', $clientere->id) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fa-solid fa-pen"></i>
                                    Editar
                                </a>

                                <a href="{{ route('citas.nuevaCliente', $clientere->id) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fa-solid fa-heart-circle-plus"></i>
                                    Nueva cita
                                </a>

                                <a href="{{ route('citas.historial', $clientere->id) }}"
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    Historial
                                </a>

                                <a href="https://wa.me/{{ $telefonoWhatsApp }}"
                                   class="btn btn-outline-success btn-sm"
                                   target="_blank"
                                   title="Enviar mensaje por WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>

                                <form action="{{ route('clientes.deshabilitar', $clientere->id) }}"
                                      method="POST"
                                      class="form-deshabilitar">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="fa-solid fa-ban"></i>
                                        Deshabilitar
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-users-slash text-muted fs-1 mb-3"></i>
                        <h4>No hay clientes activos</h4>
                        <p class="text-muted mb-3">
                            Registra tu primer cliente para comenzar.
                        </p>

                        <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                            <i class="fa-solid fa-user-plus me-1"></i>
                            Nuevo cliente
                        </a>
                    </div>
                </div>
            </div>

        @endforelse
    </div>

    {{-- Mensaje al buscar sin resultados --}}
    <div class="row d-none" id="sinResultados">
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="fa-solid fa-search me-1"></i>
                No se encontraron clientes con ese criterio.
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.form-deshabilitar').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: '¿Deshabilitar cliente?',
                text: 'El cliente dejará de estar disponible, pero no se eliminará.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#0d6efd',
                confirmButtonText: 'Sí, deshabilitar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    const buscarCliente = document.getElementById('buscarCliente');
    const clientes = document.querySelectorAll('.cliente-item');
    const contadorClientes = document.getElementById('contadorClientes');
    const sinResultados = document.getElementById('sinResultados');

    buscarCliente.addEventListener('input', function () {
        const termino = this.value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');

        let encontrados = 0;

        clientes.forEach(cliente => {
            const texto = cliente.dataset.buscar
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '');

            const coincide = texto.includes(termino);

            cliente.classList.toggle('d-none', !coincide);

            if (coincide) {
                encontrados++;
            }
        });

        contadorClientes.textContent = encontrados;
        sinResultados.classList.toggle('d-none', encontrados > 0);
    });
</script>

@endsection