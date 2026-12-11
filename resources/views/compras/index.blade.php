@extends('layouts.app')

@section('title', 'Viajes de compra')

@section('content')

<style>
    .viajes-hero {
        background: linear-gradient(135deg, #eef6ff, #ffffff);
        border: 0;
        border-radius: 20px;
    }

    .viajes-icono {
        width: 58px;
        height: 58px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #dbeafe;
        color: #0d6efd;
        font-size: 1.45rem;
    }

    .viajes-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
    }

    .tabla-viajes thead th {
        background-color: #f8f9fa;
        color: #6c757d;
        font-size: .78rem;
        letter-spacing: .4px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 0;
    }

    .tabla-viajes tbody tr {
        transition: background-color .2s ease;
    }

    .tabla-viajes tbody tr:hover {
        background-color: #f8fbff;
    }

    .estado-abierta {
        background: #d1e7dd;
        color: #146c43;
    }

    .estado-cerrada {
        background: #e2e3e5;
        color: #41464b;
    }

    .estado-viaje {
        border-radius: 50px;
        font-size: .76rem;
        font-weight: 600;
        padding: 6px 10px;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .viajes-hero {
        background: linear-gradient(135deg, #212a34, #211f24);
    }

    [data-bs-theme="dark"] .viajes-icono {
        background: #212934;
        color: #79a8ec;
    }

    [data-bs-theme="dark"] .tabla-viajes thead th {
        background-color: #16181a;
        color: #abb1b6;
    }

    [data-bs-theme="dark"] .tabla-viajes tbody tr:hover {
        background-color: #212934;
    }

    [data-bs-theme="dark"] .estado-abierta {
        background: #34463e;
        color: #7ee7b6;
    }

    [data-bs-theme="dark"] .estado-cerrada {
        background: #3d3e40;
        color: #cdd0d4;
    }
</style>

<div class="container my-4">

    {{-- Encabezado --}}
    <div class="card viajes-hero shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <span class="viajes-icono me-3">
                            <i class="fa-solid fa-plane-departure"></i>
                        </span>

                        <div>
                            <h2 class="mb-1">Viajes de compra</h2>
                            <p class="text-muted mb-0">
                                Administra tus lotes, productos, costos e inventario.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <a href="{{ route('compras.create') }}"
                       class="btn btn-primary px-4">
                        <i class="fa-solid fa-plus me-1"></i>
                        Nuevo viaje
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="fa-solid fa-circle-check me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabla --}}
    <div class="card viajes-card shadow-sm">
        <div class="card-body p-0">

            <div class="p-3 p-md-4 border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Lotes registrados</h5>
                        <small class="text-muted">
                            {{ $compras->total() }} viaje(s) de compra en total.
                        </small>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table tabla-viajes align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Viaje</th>
                            <th>Fecha</th>
                            <th>Ubicación</th>
                            <th>Productos</th>
                            <th>Estado</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($compras as $compra)

                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">
                                        {{ $compra->nombre }}
                                    </div>

                                    <small class="text-muted">
                                        <i class="fa-solid fa-dollar-sign me-1"></i>
                                        {{ $compra->moneda }}
                                        · Cambio: L. {{ number_format($compra->tipo_cambio, 4) }}
                                    </small>
                                </td>

                                <td>
                                    <i class="fa-solid fa-calendar-days text-primary me-1"></i>
                                    {{ $compra->fecha->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if($compra->ciudad)
                                        <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                        {{ $compra->ciudad }}
                                        <small class="text-muted d-block ms-3">
                                            {{ $compra->pais }}
                                        </small>
                                    @else
                                        <span class="text-muted">Sin ciudad registrada</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="fa-solid fa-boxes-stacked text-primary me-1"></i>
                                        {{ $compra->detalles_count }} producto(s)
                                        · {{ (int) $compra->detalles_sum_cantidad }} unid.
                                    </span>
                                    <small class="text-muted d-block mt-1">
                                        Costo: L. {{ number_format((float) $compra->detalles_sum_costo_global, 2) }}
                                    </small>
                                </td>

                                <td>
                                    <span class="estado-viaje
                                        {{ $compra->estado === 'abierta'
                                            ? 'estado-abierta'
                                            : 'estado-cerrada' }}">
                                        <i class="fa-solid
                                            {{ $compra->estado === 'abierta'
                                                ? 'fa-lock-open'
                                                : 'fa-lock' }}
                                            me-1"></i>

                                        {{ ucfirst($compra->estado) }}
                                    </span>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end flex-wrap gap-2">

                                        <a href="{{ route('compras.show', $compra) }}"
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fa-solid fa-boxes-stacked"></i>
                                            Administrar
                                        </a>

                                        @if($compra->estado === 'abierta')
                                            <a href="{{ route('compras.edit', $compra) }}"
                                               class="btn btn-outline-secondary btn-sm"
                                               title="Editar viaje">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <form action="{{ route('compras.destroy', $compra) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este viaje y todos sus productos?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fa-solid fa-plane-slash text-muted fs-1 mb-3"></i>

                                    <h5>No hay viajes registrados</h5>

                                    <p class="text-muted mb-3">
                                        Crea tu primer viaje para comenzar a registrar productos.
                                    </p>

                                    <a href="{{ route('compras.create') }}"
                                       class="btn btn-primary">
                                        <i class="fa-solid fa-plus me-1"></i>
                                        Nuevo viaje
                                    </a>
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($compras->hasPages())
                <div class="p-3 border-top d-flex justify-content-center">
                    {{ $compras->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

@endsection