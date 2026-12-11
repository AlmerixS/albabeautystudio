@extends('layouts.app')

@section('title', 'Bitácora de actividad')

@section('content')

<style>
    .resumen-bitacora {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 12px;
    }

    .resumen-bitacora > div {
        background: #ffffff;
        border: 1px solid #eceef0;
        border-radius: 14px;
        padding: 12px 14px;
    }

    .resumen-bitacora small {
        display: block;
        font-size: 12px;
        color: #8a8f94;
    }

    .resumen-bitacora strong {
        font-size: 20px;
        letter-spacing: -.01em;
    }

    .tabla-bitacora td {
        vertical-align: top;
    }

    .tabla-bitacora .dia td {
        background: #fafafb;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #8a8f94;
        padding-top: .55rem;
        padding-bottom: .55rem;
    }

    .tabla-bitacora .hora {
        font-weight: 600;
        white-space: nowrap;
    }

    .tabla-bitacora .hace {
        font-size: 12px;
        color: #8a8f94;
        white-space: nowrap;
    }

    .avatar-bitacora {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8dde7;
        color: #c94775;
        font-size: .75rem;
        font-weight: 700;
    }

    .avatar-bitacora.sin-sesion {
        background: #f3f4f6;
        color: #8a8f94;
    }

    .descripcion-bitacora {
        min-width: 260px;
        max-width: 520px;
    }

    .dispositivo {
        font-size: 12.5px;
        color: #6e737a;
        white-space: nowrap;
    }

    .dispositivo i {
        width: 14px;
        text-align: center;
        margin-right: 4px;
    }

    /* Detalle desplegable: cambios antes → después y datos técnicos */
    .detalle-actividad summary {
        display: inline-block;
        margin-top: 4px;
        font-size: 12.5px;
        font-weight: 600;
        color: #c94775;
        cursor: pointer;
        list-style: none;
        -webkit-user-select: none;
        user-select: none;
    }

    .detalle-actividad summary::-webkit-details-marker {
        display: none;
    }

    .detalle-actividad summary i {
        transition: transform .2s var(--alba-ease-out);
    }

    .detalle-actividad[open] summary i {
        transform: rotate(90deg);
    }

    .detalle-actividad .caja {
        margin-top: 8px;
        padding: 10px 12px;
        background: #fafafb;
        border: 1px solid #eceef0;
        border-radius: 10px;
        font-size: 12.5px;
    }

    .detalle-actividad table {
        width: 100%;
        margin-bottom: 0;
    }

    .detalle-actividad th {
        font-weight: 600;
        color: #6e737a;
        padding: 3px 8px 3px 0;
        white-space: nowrap;
        vertical-align: top;
    }

    .detalle-actividad td {
        padding: 3px 0;
        vertical-align: top;
    }

    .detalle-actividad .antes {
        color: #b05450;
        text-decoration: line-through;
        text-decoration-color: rgba(176, 84, 80, .4);
    }

    .detalle-actividad .despues {
        color: #2f8a5f;
        font-weight: 600;
    }

    .detalle-actividad .tecnico {
        color: #8a8f94;
        word-break: break-all;
    }

    /*
     * En el celular cada registro es una tarjeta: hora y usuario arriba,
     * la acción, lo que hizo y el dispositivo debajo. Sin desplazar de lado.
     */
    @media (max-width: 767.98px) {
        .tabla-bitacora thead {
            display: none;
        }

        .tabla-bitacora,
        .tabla-bitacora tbody {
            display: block;
        }

        .tabla-bitacora tr {
            display: grid;
            grid-template-columns: auto 1fr;
            grid-template-areas:
                "hora usuario"
                "accion accion"
                "que que"
                "disp disp";
            gap: 6px 12px;
            padding: 12px 14px;
            border-bottom: 1px solid #eef0f2;
        }

        .tabla-bitacora tr.dia {
            display: block;
            padding: 0;
        }

        .tabla-bitacora tr.dia td {
            display: block;
            padding: 8px 14px;
        }

        .tabla-bitacora td {
            display: block;
            padding: 0 !important;
            border: 0 !important;
        }

        .tabla-bitacora td:nth-child(1) { grid-area: hora; }
        .tabla-bitacora td:nth-child(2) { grid-area: usuario; align-self: center; }
        .tabla-bitacora td:nth-child(3) { grid-area: accion; display: flex; align-items: center; gap: 8px; }
        .tabla-bitacora td:nth-child(3) .small { margin: 0 !important; }
        .tabla-bitacora td:nth-child(4) { grid-area: que; }
        .tabla-bitacora td:nth-child(5) { grid-area: disp; display: flex; gap: 14px; flex-wrap: wrap; }

        .descripcion-bitacora {
            min-width: 0;
            max-width: none;
        }

        .table-responsive:has(.tabla-bitacora) {
            overflow: visible;
        }
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .resumen-bitacora > div {
        background: #211f24;
        border: 1px solid #383b3d;
    }

    [data-bs-theme="dark"] .resumen-bitacora small {
        color: #a6aaae;
    }

    [data-bs-theme="dark"] .tabla-bitacora .dia td {
        background: #171719;
        color: #a6aaae;
    }

    [data-bs-theme="dark"] .tabla-bitacora .hace {
        color: #a6aaae;
    }

    [data-bs-theme="dark"] .avatar-bitacora {
        background: #342128;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .avatar-bitacora.sin-sesion {
        background: #161618;
        color: #a6aaae;
    }

    [data-bs-theme="dark"] .dispositivo {
        color: #adb0b5;
    }

    [data-bs-theme="dark"] .detalle-actividad summary {
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .detalle-actividad .caja {
        background: #171719;
        border: 1px solid #383b3d;
    }

    [data-bs-theme="dark"] .detalle-actividad th {
        color: #adb0b5;
    }

    [data-bs-theme="dark"] .detalle-actividad .antes {
        color: #cf9896;
    }

    [data-bs-theme="dark"] .detalle-actividad .despues {
        color: #8dd8b5;
    }

    [data-bs-theme="dark"] .detalle-actividad .tecnico {
        color: #a6aaae;
    }

    @media (max-width: 767.98px) {
        [data-bs-theme="dark"] .tabla-bitacora tr {
            border-bottom: 1px solid #373a3d;
        }
    }
</style>

@php
    $hayFiltros = collect($filtros)->filter(fn ($v) => $v !== '')->isNotEmpty();
    $diaAnterior = null;
@endphp

<div class="container-fluid px-0">

    {{-- Encabezado --}}
    <div class="alba-encabezado mb-4">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="alba-icono me-3">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div>
                        <h3>Bitácora de actividad</h3>
                        <p>Todo lo que hacen los usuarios en la app: qué hicieron, cuándo y desde qué dispositivo.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('bitacora.exportar', array_filter($filtros, fn ($v) => $v !== '')) }}" class="btn btn-outline-primary">
                    <i class="fa-solid fa-file-excel me-1"></i>
                    Descargar Excel
                </a>
            </div>
        </div>
    </div>

    {{-- Resumen --}}
    <div class="resumen-bitacora mb-4">
        <div>
            <small>Acciones de hoy</small>
            <strong>{{ $resumen['hoy'] }}</strong>
        </div>
        <div>
            <small>Usuarios activos hoy</small>
            <strong>{{ $resumen['usuariosHoy'] }}</strong>
        </div>
        <div>
            <small>Intentos fallidos de ingreso hoy</small>
            <strong class="{{ $resumen['fallidosHoy'] > 0 ? 'text-danger' : '' }}">{{ $resumen['fallidosHoy'] }}</strong>
        </div>
        <div>
            <small>{{ $hayFiltros ? 'Registros con estos filtros' : 'Registros en total' }}</small>
            <strong>{{ number_format($resumen['total']) }}</strong>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('bitacora.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-md-6 col-xl-4">
                    <label class="form-label" for="buscar">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" id="buscar" name="buscar" class="form-control"
                               value="{{ $filtros['buscar'] }}" placeholder="Texto, usuario o IP">
                    </div>
                </div>

                <div class="col-6 col-md-3 col-xl-3">
                    <label class="form-label" for="usuario">Usuario</label>
                    <select id="usuario" name="usuario" class="form-select">
                        <option value="">Todos</option>
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id }}" @selected($filtros['usuario'] === (string) $u->id)>{{ $u->name }}</option>
                        @endforeach
                        <option value="sin" @selected($filtros['usuario'] === 'sin')>Sin sesión (intentos fallidos)</option>
                    </select>
                </div>

                <div class="col-6 col-md-3 col-xl-3">
                    <label class="form-label" for="modulo">Módulo</label>
                    <select id="modulo" name="modulo" class="form-select">
                        <option value="">Todos</option>
                        @foreach($modulos as $modulo)
                            <option value="{{ $modulo }}" @selected($filtros['modulo'] === $modulo)>{{ $modulo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label" for="accion">Tipo de acción</label>
                    <select id="accion" name="accion" class="form-select">
                        <option value="">Todas</option>
                        @foreach($acciones as $clave => [$nombre])
                            <option value="{{ $clave }}" @selected($filtros['accion'] === $clave)>{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label" for="desde">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-control" value="{{ $filtros['desde'] }}">
                </div>

                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label" for="hasta">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control" value="{{ $filtros['hasta'] }}">
                </div>

                <div class="col-12 col-md-12 col-xl-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filtrar
                    </button>
                    @if($hayFiltros)
                        <a href="{{ route('bitacora.index') }}" class="btn btn-outline-secondary" title="Quitar filtros">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Registros --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($actividades->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="fa-solid fa-clipboard-list text-primary fs-1 mb-3"></i>
                    <h5>{{ $hayFiltros ? 'No hay actividad con estos filtros' : 'Todavía no hay actividad registrada' }}</h5>
                    <p class="text-muted mb-0">Cada acción que se haga en la app va a aparecer aquí.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table tabla-bitacora mb-0">
                        <thead>
                            <tr>
                                <th>Hora</th>
                                <th>Usuario</th>
                                <th>Acción</th>
                                <th>Qué hizo</th>
                                <th>Dispositivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($actividades as $actividad)
                                @php
                                    $fecha = $actividad->created_at;
                                    $dia = $fecha->toDateString();
                                @endphp

                                @if($dia !== $diaAnterior)
                                    @php $diaAnterior = $dia; @endphp
                                    <tr class="dia">
                                        <td colspan="5">
                                            @if($fecha->isToday())
                                                Hoy · {{ $fecha->translatedFormat('j \d\e F') }}
                                            @elseif($fecha->isYesterday())
                                                Ayer · {{ $fecha->translatedFormat('j \d\e F') }}
                                            @else
                                                {{ $fecha->translatedFormat('l j \d\e F \d\e Y') }}
                                            @endif
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td>
                                        <div class="hora">{{ $fecha->format('h:i a') }}</div>
                                        <div class="hace">{{ $fecha->diffForHumans() }}</div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($actividad->usuario)
                                                <span class="avatar-bitacora">{{ mb_strtoupper(mb_substr($actividad->usuario, 0, 1)) }}</span>
                                                <span class="fw-semibold text-nowrap">{{ $actividad->usuario }}</span>
                                            @else
                                                <span class="avatar-bitacora sin-sesion"><i class="fa-solid fa-user-slash"></i></span>
                                                <span class="text-muted text-nowrap">Sin sesión</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <span class="accion accion-{{ $actividad->accion_tono }}">
                                            <i class="fa-solid {{ $actividad->accion_icono }}"></i>
                                            {{ $actividad->accion_nombre }}
                                        </span>
                                        <div class="small text-muted mt-1">{{ $actividad->modulo }}</div>
                                    </td>

                                    <td class="descripcion-bitacora">
                                        {{ $actividad->descripcion }}

                                        <details class="detalle-actividad">
                                            <summary>
                                                <i class="fa-solid fa-chevron-right fa-xs me-1"></i>
                                                {{ $actividad->cambios ? 'Ver cambios (' . count($actividad->cambios) . ')' : 'Detalles' }}
                                            </summary>
                                            <div class="caja">
                                                @if($actividad->cambios)
                                                    <table class="mb-2">
                                                        @foreach($actividad->cambios as $campo => $cambio)
                                                            <tr>
                                                                <th>{{ $campo }}</th>
                                                                <td>
                                                                    <span class="antes">{{ $cambio['antes'] ?? '—' }}</span>
                                                                    <i class="fa-solid fa-arrow-right fa-xs mx-1 text-muted"></i>
                                                                    <span class="despues">{{ $cambio['despues'] ?? '—' }}</span>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </table>
                                                @endif
                                                <table>
                                                    <tr>
                                                        <th>Fecha</th>
                                                        <td>{{ $fecha->format('d/m/Y h:i:s a') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>IP</th>
                                                        <td>{{ $actividad->ip ?? '—' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Dirección</th>
                                                        <td class="tecnico">{{ $actividad->metodo }} /{{ $actividad->ruta }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Navegador</th>
                                                        <td class="tecnico">{{ $actividad->navegador ?? '—' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </details>
                                    </td>

                                    <td>
                                        <div class="dispositivo">
                                            <i class="fa-solid {{ $actividad->icono_dispositivo }}"></i>{{ $actividad->dispositivo }}
                                        </div>
                                        <div class="dispositivo"><i class="fa-solid fa-network-wired"></i>{{ $actividad->ip ?? '—' }}</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if($actividades->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $actividades->links() }}
        </div>
    @endif

</div>

@endsection
