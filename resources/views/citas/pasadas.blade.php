@extends('layouts.app')


@section('title', 'Citas de fecha pasada')


@section('content')

<style>
    .cita-pasada-card {
        border: 0;
        border-left: 4px solid #e9c46a;
        border-radius: 14px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .cita-pasada-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .8rem 1.5rem rgba(0, 0, 0, .10) !important;
    }

    .cita-pasada-card .card-header {
        background-color: #fdf9ef;
        border-bottom: 1px solid #f3e2b8;
    }

    .cita-pasada-card .detalle-cita {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 12px;
    }

    .cita-pasada-card .detalle-cita p:last-child {
        margin-bottom: 0;
    }

    .acciones-cita .btn {
        border-radius: 8px;
    }

    .buscador-citas {
        border-radius: 12px;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .cita-pasada-card .card-header {
        background-color: #342e21;
        border-bottom: 1px solid #4d4637;
    }

    [data-bs-theme="dark"] .cita-pasada-card .detalle-cita {
        background: #16181a;
    }
</style>

<div class="row">
    <div class="col-12">

        {{-- Encabezado --}}
        <div class="alba-encabezado mb-4">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <div class="d-flex align-items-center">
                        <div class="alba-icono ambar me-3">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>

                        <div>
                            <h3 class="mb-1">Citas con fecha pasada</h3>
                            <p class="mb-0 text-muted">
                                Citas que siguen pendientes, pero cuya fecha y hora ya pasaron.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-5 text-md-end">
                    <a href="{{ route('citas.index') }}" class="btn btn-outline-primary">
                        <i class="fa-solid fa-calendar-check me-1"></i>
                        Citas activas
                    </a>
                </div>
            </div>
        </div>

        {{-- Buscador --}}
        <div class="card border-0 shadow-sm buscador-citas mb-4">
            <div class="card-body p-3">
                <form action="{{ route('citas.pasadas') }}" method="GET">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-9">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                </span>

                                <input type="text"
                                       name="buscar"
                                       class="form-control"
                                       value="{{ $buscar }}"
                                       placeholder="Buscar por cliente o zona a trabajar...">
                            </div>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                Buscar
                            </button>

                            @if($buscar)
                                <a href="{{ route('citas.pasadas') }}"
                                   class="btn btn-outline-secondary"
                                   title="Limpiar búsqueda">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Listado --}}
        <div class="row">
            @forelse($citas as $cita)

                @php
                    $nombreCliente = $cita->cliente
                        ? $cita->cliente->nombre . ' ' . $cita->cliente->apellido
                        : $cita->cliente_manual;

                    $abono = $cita->abono ?? 0;
                    $saldo = $cita->precio - $abono;
                @endphp

                <div class="col-12 col-md-6 col-xl-4 mb-4">
                    <div class="card cita-pasada-card shadow-sm h-100">

                        <div class="card-header p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h5 class="mb-1 fw-bold">
                                        <i class="fa-solid fa-user text-primary me-1"></i>
                                        {{ $nombreCliente }}
                                    </h5>

                                    <small class="text-muted">
                                        <i class="fa-solid fa-calendar-xmark me-1"></i>
                                        {{ optional($cita->fecha_cita)->format('d/m/Y') }} · {{ \Illuminate\Support\Str::substr($cita->hora, 0, 5) }}
                                    </small>
                                </div>

                                <span class="estado estado-pendiente">
                                    Pendiente
                                </span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <p class="mb-3">
                                <i class="fa-solid fa-spa text-primary me-1"></i>
                                <strong>Zonas:</strong> {{ $cita->zonas }}
                            </p>

                            <div class="detalle-cita mb-3">
                                <p class="d-flex justify-content-between">
                                    <span class="text-muted">Precio</span>
                                    <strong>Lps. {{ number_format($cita->precio, 2) }}</strong>
                                </p>

                                <p class="d-flex justify-content-between">
                                    <span class="text-muted">Abono</span>
                                    <strong class="text-success">
                                        Lps. {{ number_format($abono, 2) }}
                                    </strong>
                                </p>

                                <p class="d-flex justify-content-between">
                                    <span class="text-muted">Saldo pendiente</span>
                                    <strong class="{{ $saldo > 0 ? 'text-danger' : 'text-success' }}">
                                        Lps. {{ number_format($saldo, 2) }}
                                    </strong>
                                </p>
                            </div>

                            <div class="mt-auto">
                                <div class="d-flex flex-wrap gap-2 acciones-cita">

                                    <a href="{{ route('citas.edit', $cita->id) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Editar
                                    </a>

                                    <a href="{{ route('citas.abonar', $cita) }}"
                                       class="btn btn-outline-success btn-sm">
                                        <i class="fa-solid fa-money-bill-wave"></i>
                                        Abonar
                                    </a>

                                    <a href="#"
                                       class="btn btn-outline-secondary btn-sm"
                                       onclick="mostrarHistorial(
                                           {{ $cita->id }},
                                           @json($cita->cliente_id)
                                       )">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                        Historial
                                    </a>

                                    <a href="{{ route('citas.pdf', $cita->id) }}"
                                       target="_blank"
                                       class="btn btn-outline-secondary btn-sm">
                                        <i class="fa-solid fa-file-pdf"></i>
                                        PDF
                                    </a>

                                    <form action="{{ route('citas.cancelar', $cita->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Deseas cancelar esta cita?')">
                                        @csrf
                                        @method('PUT')

                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm">
                                            <i class="fa-solid fa-ban"></i>
                                            Cancelar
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
                            <i class="fa-solid fa-calendar-check text-success fs-1 mb-3"></i>

                            <h4>No hay citas pendientes con fecha pasada</h4>

                            @if($buscar)
                                <p class="text-muted mb-3">
                                    No se encontraron resultados para
                                    <strong>"{{ $buscar }}"</strong>.
                                </p>

                                <a href="{{ route('citas.pasadas') }}"
                                   class="btn btn-outline-secondary">
                                    Limpiar búsqueda
                                </a>
                            @else
                                <p class="text-muted mb-0">
                                    Todas las citas pendientes están dentro de su fecha y hora programada.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

            @endforelse
        </div>

        @if($citas->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $citas->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
