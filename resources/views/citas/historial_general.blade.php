@extends('layouts.app')

@section('title', 'Historial de citas')

@section('content')

<style>
    .resumen-historial {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }

    .resumen-historial a {
        display: block;
        text-decoration: none;
        color: inherit;
        background: #ffffff;
        border: 1px solid #eceef0;
        border-radius: 14px;
        padding: 12px 14px;
        transition: border-color .15s ease, box-shadow .15s ease, transform .16s var(--alba-ease-out);
    }

    .resumen-historial a:active {
        transform: scale(.98);
    }

    .resumen-historial a.activo {
        border-color: #e4a9bf;
        box-shadow: 0 0 0 3px rgba(223, 95, 142, .12);
    }

    .resumen-historial small {
        display: block;
        font-size: 12px;
        color: #8a8f94;
    }

    .resumen-historial strong {
        font-size: 20px;
        letter-spacing: -.01em;
    }

    .resumen-historial .pie {
        font-size: 12px;
        color: #8a8f94;
    }

    .tabla-historial td {
        vertical-align: middle;
    }

    .tabla-historial .fecha {
        font-weight: 600;
        white-space: nowrap;
    }

    .tabla-historial .hora {
        font-size: 12px;
        color: #8a8f94;
    }

    .tabla-historial .servicio {
        max-width: 280px;
    }

    .tabla-historial .acciones .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .fila-cancelada td {
        opacity: .7;
    }

    @media (hover: hover) and (pointer: fine) {
        .resumen-historial a:hover {
            border-color: #e4a9bf;
        }
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .resumen-historial a {
        background: #211f24;
        border: 1px solid #383b3d;
    }

    [data-bs-theme="dark"] .resumen-historial small {
        color: #a6aaae;
    }

    [data-bs-theme="dark"] .resumen-historial .pie {
        color: #a6aaae;
    }

    [data-bs-theme="dark"] .tabla-historial .hora {
        color: #a6aaae;
    }
</style>

@php
    $L = fn ($monto) => 'L. ' . number_format((float) $monto, 2);
    $consulta = array_filter(['buscar' => $buscar, 'desde' => $desde, 'hasta' => $hasta]);
    $urlFiltro = fn ($clave) => route('citas.historialGeneral', $consulta + ['estado' => $clave]);
@endphp

<div class="container-fluid px-0">

    {{-- Encabezado --}}
    <div class="alba-encabezado mb-4">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="alba-icono me-3">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                    <div>
                        <h3>Historial de citas</h3>
                        <p>Todas las citas, de cualquier estado y fecha. Aquí quedan guardadas las que ya pasaron.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('citas.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i>
                    Citas pendientes
                </a>
            </div>
        </div>
    </div>

    {{-- Resumen: cada tarjeta también es un filtro --}}
    <div class="resumen-historial mb-4">
        <a href="{{ $urlFiltro('todas') }}" class="{{ $filtro === 'todas' ? 'activo' : '' }}">
            <small>Todas</small>
            <strong>{{ (int) $resumen->total }}</strong>
            <div class="pie">en el rango elegido</div>
        </a>
        <a href="{{ $urlFiltro('proximas') }}" class="{{ $filtro === 'proximas' ? 'activo' : '' }}">
            <small>Pendientes próximas</small>
            <strong>{{ (int) $resumen->proximas }}</strong>
            <div class="pie"><span class="estado estado-pendiente">Pendiente</span></div>
        </a>
        <a href="{{ $urlFiltro('vencidas') }}" class="{{ $filtro === 'vencidas' ? 'activo' : '' }}">
            <small>Saldos pendientes</small>
            <strong>{{ (int) $resumen->vencidas }}</strong>
            <div class="pie">Por cobrar {{ $L($resumen->por_cobrar) }}</div>
        </a>
        <a href="{{ $urlFiltro('pagadas') }}" class="{{ $filtro === 'pagadas' ? 'activo' : '' }}">
            <small>Pagadas</small>
            <strong class="text-success">{{ (int) $resumen->pagadas }}</strong>
            <div class="pie">Cobrado {{ $L($resumen->cobrado) }}</div>
        </a>
        <a href="{{ $urlFiltro('canceladas') }}" class="{{ $filtro === 'canceladas' ? 'activo' : '' }}">
            <small>Canceladas</small>
            <strong class="text-danger">{{ (int) $resumen->canceladas }}</strong>
            <div class="pie">no se cuentan en lo cobrado</div>
        </a>
    </div>

    {{-- Filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('citas.historialGeneral') }}" method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="estado" value="{{ $filtro }}">

                <div class="col-12 col-lg-5">
                    <label class="form-label" for="buscar">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" id="buscar" name="buscar" class="form-control"
                               value="{{ $buscar }}" placeholder="Clienta, zona o tratamiento">
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label" for="desde">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-control" value="{{ $desde }}">
                </div>

                <div class="col-6 col-lg-2">
                    <label class="form-label" for="hasta">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control" value="{{ $hasta }}">
                </div>

                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    @if($buscar || $desde || $hasta || $filtro !== 'todas')
                        <a href="{{ route('citas.historialGeneral') }}" class="btn btn-outline-secondary" title="Quitar filtros">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Listado --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($citas->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="fa-solid fa-box-archive text-primary fs-1 mb-3"></i>
                    <h5>No hay citas con estos filtros</h5>
                    <p class="text-muted mb-0">Prueba con otro estado o con otro rango de fechas.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover tabla-historial mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Clienta</th>
                                <th>Servicio</th>
                                <th class="text-end">Precio</th>
                                <th class="text-end">Abonado</th>
                                <th class="text-end">Saldo</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($citas as $cita)
                                @php
                                    $vencida = $cita->estado === 'Pendiente' && $cita->fechaYaPaso();
                                @endphp
                                <tr class="{{ $cita->estado === 'Cancelada' ? 'fila-cancelada' : '' }}">
                                    <td>
                                        <div class="fecha">{{ optional($cita->fecha_cita)->format('d/m/Y') }}</div>
                                        <div class="hora">{{ \Illuminate\Support\Str::substr($cita->hora, 0, 5) }}</div>
                                    </td>
                                    <td>
                                        @if($cita->cliente_id)
                                            <a href="{{ route('citas.historial', $cita->cliente_id) }}" class="fw-semibold text-reset" title="Ver su historial">
                                                {{ $cita->nombre_cliente }}
                                            </a>
                                        @else
                                            <div class="fw-semibold">{{ $cita->nombre_cliente }}</div>
                                            <small class="text-muted">Cliente general</small>
                                        @endif
                                    </td>
                                    <td class="servicio">
                                        <div class="text-truncate">{{ $cita->zonas }}</div>
                                        @if($cita->tratamiento)
                                            <small class="text-muted">
                                                {{ $cita->tratamiento }} · sesión {{ $cita->numero_sesion }}/{{ $cita->sesiones_totales }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">{{ $L($cita->precio) }}</td>
                                    <td class="text-end text-nowrap text-success">{{ $L($cita->abono) }}</td>
                                    <td class="text-end text-nowrap {{ $cita->estado === 'Pendiente' && $cita->saldo_pendiente > 0 ? 'text-danger' : 'text-muted' }}">
                                        {{ $L($cita->estado === 'Cancelada' ? 0 : $cita->saldo_pendiente) }}
                                    </td>
                                    <td>
                                        @if($cita->estado === 'Pagada')
                                            <span class="estado estado-pagada">Pagada</span>
                                        @elseif($cita->estado === 'Cancelada')
                                            <span class="estado estado-cancelada">Cancelada</span>
                                        @elseif($vencida)
                                            <span class="estado estado-pendiente"><i class="fa-solid fa-clock-rotate-left"></i> Fecha pasada</span>
                                        @else
                                            <span class="estado estado-pendiente">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap acciones">
                                        <a href="{{ route('citas.edit', $cita->id) }}" class="btn btn-sm btn-outline-primary" title="Ver / editar">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="{{ route('citas.abonar', $cita) }}" class="btn btn-sm btn-outline-success" title="Pagos">
                                            <i class="fa-solid fa-receipt"></i>
                                        </a>
                                        <a href="{{ route('citas.pdf', $cita->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="PDF">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if($citas->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $citas->links() }}
        </div>
    @endif

</div>

@endsection
