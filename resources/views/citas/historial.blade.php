@extends('layouts.app')

@section('title', 'Historial de ' . $clienteModel->nombre)

@section('content')

<style>
    .historial-clienta .avatar {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--alba-rosa-icono);
        color: var(--bs-primary);
        font-size: 1.3rem;
        font-weight: 700;
    }

    .resumen-clienta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }

    .resumen-clienta > div {
        background: var(--alba-superficie, var(--bs-body-bg));
        border: 1px solid var(--bs-border-color);
        border-radius: 14px;
        padding: 12px 14px;
    }

    .resumen-clienta small {
        display: block;
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .resumen-clienta strong {
        font-size: 1.2rem;
        letter-spacing: -.01em;
        font-variant-numeric: tabular-nums;
    }

    /* Pestañas */
    .pestanas-historial {
        display: flex;
        flex-wrap: nowrap;
        gap: 6px;
        padding: 4px;
        background: var(--bs-tertiary-bg);
        border-radius: 14px;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .pestanas-historial .nav-link {
        flex: 1 0 auto;
        border-radius: 10px;
        color: var(--bs-secondary-color);
        font-weight: 600;
        font-size: .92rem;
        padding: 8px 14px;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background-color .18s ease, color .18s ease, transform .16s var(--alba-ease-out, ease-out);
    }

    .pestanas-historial .nav-link:active {
        transform: scale(.97);
    }

    .pestanas-historial .nav-link.active {
        background: var(--alba-superficie, var(--bs-body-bg));
        color: var(--bs-body-color);
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
    }

    .pestanas-historial .cuenta {
        min-width: 22px;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: .75rem;
        background: var(--alba-gris-suave);
        color: var(--alba-gris);
        font-variant-numeric: tabular-nums;
    }

    .pestanas-historial .nav-link.active .cuenta {
        background: var(--alba-rosa-suave);
        color: var(--bs-primary);
    }

    /* Citas */
    .cita-historial {
        display: grid;
        grid-template-columns: 92px 1fr auto;
        gap: 14px;
        align-items: center;
        padding: 14px 16px;
        border-bottom: 1px solid var(--bs-border-color);
    }

    .cita-historial:last-child {
        border-bottom: 0;
    }

    .cita-historial .fecha {
        text-align: center;
        border-radius: 12px;
        padding: 6px 4px;
        background: var(--bs-tertiary-bg);
        font-variant-numeric: tabular-nums;
    }

    .cita-historial .fecha .dia {
        display: block;
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1.1;
    }

    .cita-historial .fecha .mes,
    .cita-historial .fecha .hora {
        display: block;
        font-size: 11.5px;
        color: var(--bs-secondary-color);
    }

    .cita-historial .min-w-0 {
        min-width: 0;
    }

    .cita-historial .servicio {
        font-weight: 600;
    }

    .cita-historial .detalle {
        font-size: 13px;
        color: var(--bs-secondary-color);
    }

    .cita-historial .montos {
        font-size: 13px;
        margin-top: 4px;
        display: flex;
        flex-wrap: wrap;
        gap: 4px 14px;
        font-variant-numeric: tabular-nums;
    }

    .cita-historial .acciones {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .cita-historial .acciones .btn {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .cita-historial.cancelada .servicio,
    .cita-historial.cancelada .montos {
        opacity: .7;
    }

    @media (max-width: 400px) {
        .pestanas-historial .nav-link i {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .pestanas-historial .nav-link {
            padding: 8px 10px;
            gap: 6px;
            font-size: .86rem;
        }

        .cita-historial {
            grid-template-columns: 72px 1fr;
        }

        .cita-historial .acciones {
            grid-column: 1 / -1;
            justify-content: flex-end;
        }
    }
</style>

@php
    $L = fn ($monto) => 'L. ' . number_format((float) $monto, 2);

    $pestanas = [
        'pendientes' => ['Pendientes', 'fa-regular fa-calendar', 'Citas que todavía no llegan.'],
        'realizadas' => ['Realizadas', 'fa-solid fa-circle-check', 'Citas cuya fecha ya pasó.'],
        'canceladas' => ['Canceladas', 'fa-solid fa-ban', 'Citas que se cancelaron.'],
    ];

    $vacios = [
        'pendientes' => 'No tiene citas próximas.',
        'realizadas' => 'Todavía no tiene citas realizadas.',
        'canceladas' => 'No tiene citas canceladas.',
    ];
@endphp

<div class="container-fluid px-0 historial-clienta">

    {{-- Encabezado --}}
    <div class="alba-encabezado mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="avatar">{{ mb_strtoupper(mb_substr($clienteModel->nombre, 0, 1)) }}</span>
                <div>
                    <h3>{{ $clienteModel->nombre }} {{ $clienteModel->apellido }}</h3>
                    <p>
                        Historial de citas
                        @if($clienteModel->telefono)
                            · {{ $clienteModel->telefono }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i>
                    Clientes
                </a>
                <a href="{{ route('citas.createDesdeHistorial', ['cliente' => $clienteModel->id]) }}" class="btn btn-primary">
                    <i class="fa-solid fa-calendar-plus me-1"></i>
                    Nueva cita
                </a>
            </div>
        </div>
    </div>

    {{-- Resumen --}}
    <div class="resumen-clienta mb-4">
        <div>
            <small>Citas</small>
            <strong>{{ $resumen['total'] }}</strong>
            <small>sin contar canceladas</small>
        </div>
        <div>
            <small>Ha pagado</small>
            <strong class="text-success">{{ $L($resumen['pagado']) }}</strong>
        </div>
        <div>
            <small>Debe</small>
            <strong class="{{ $resumen['debe'] > 0 ? 'text-danger' : '' }}">{{ $L($resumen['debe']) }}</strong>
            @if($resumen['por_pagar'] > 0)
                <small>+ {{ $L($resumen['por_pagar']) }} de citas próximas</small>
            @else
                <small>de citas que ya pasaron</small>
            @endif
        </div>
        <div>
            <small>Última visita</small>
            <strong>{{ $resumen['ultima']?->format('d/m/Y') ?? '—' }}</strong>
            @if($resumen['proxima'])
                <small>Próxima: {{ $resumen['proxima']->format('d/m/Y') }}</small>
            @endif
        </div>
    </div>

    {{-- Buscador --}}
    <form method="GET" action="{{ route('citas.historial', $clienteModel->id) }}" class="mb-3">
        <input type="hidden" name="pestana" value="{{ $pestana }}">
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="text" name="buscar" class="form-control" value="{{ $buscar }}"
                   placeholder="Buscar por zona, tratamiento u observaciones">
            @if($buscar)
                <a href="{{ route('citas.historial', ['cliente' => $clienteModel->id, 'pestana' => $pestana]) }}"
                   class="btn btn-outline-secondary" title="Limpiar búsqueda">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
            <button type="submit" class="btn btn-primary">Buscar</button>
        </div>
    </form>

    {{-- Pestañas --}}
    <nav class="nav pestanas-historial mb-3" role="tablist">
        @foreach($pestanas as $clave => [$nombre, $icono])
            <button type="button"
                    class="nav-link {{ $pestana === $clave ? 'active' : '' }}"
                    data-bs-toggle="pill"
                    data-bs-target="#pestana-{{ $clave }}"
                    data-pestana="{{ $clave }}"
                    role="tab"
                    aria-selected="{{ $pestana === $clave ? 'true' : 'false' }}">
                <i class="{{ $icono }}"></i>
                {{ $nombre }}
                <span class="cuenta">{{ $grupos[$clave]->count() }}</span>
            </button>
        @endforeach
    </nav>

    <div class="tab-content">
        @foreach($pestanas as $clave => [$nombre, $icono, $explicacion])
            <div class="tab-pane fade {{ $pestana === $clave ? 'show active' : '' }}" id="pestana-{{ $clave }}" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        @forelse($grupos[$clave] as $cita)
                            @php
                                $debe = $cita->estado === 'Pendiente' && $cita->saldo_pendiente > 0;
                            @endphp
                            <div class="cita-historial {{ $cita->estado === 'Cancelada' ? 'cancelada' : '' }}">

                                <div class="fecha">
                                    <span class="dia">{{ $cita->fecha_cita->format('d') }}</span>
                                    <span class="mes">{{ ucfirst($cita->fecha_cita->translatedFormat('M Y')) }}</span>
                                    <span class="hora">{{ \Carbon\Carbon::parse($cita->hora)->format('h:i a') }}</span>
                                </div>

                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="servicio">{{ $cita->zonas ?: 'Sin zona' }}</span>

                                        @if($cita->estado === 'Cancelada')
                                            <span class="estado estado-cancelada">Cancelada</span>
                                        @elseif($cita->estado === 'Pagada')
                                            <span class="estado estado-pagada">Pagada</span>
                                        @elseif($debe && $clave === 'realizadas')
                                            <span class="estado estado-cancelada">Debe {{ $L($cita->saldo_pendiente) }}</span>
                                        @else
                                            <span class="estado estado-pendiente">Pendiente</span>
                                        @endif
                                    </div>

                                    @if($cita->tratamiento)
                                        <div class="detalle">
                                            {{ $cita->tratamiento }} · sesión {{ $cita->numero_sesion }}/{{ $cita->sesiones_totales }}
                                        </div>
                                    @endif

                                    @if($cita->observaciones)
                                        <div class="detalle text-truncate">{{ $cita->observaciones }}</div>
                                    @endif

                                    <div class="montos">
                                        <span>Precio <strong>{{ $L($cita->precio) }}</strong></span>
                                        @if($cita->estado !== 'Cancelada')
                                            <span>Abonado <strong class="text-success">{{ $L($cita->abono) }}</strong></span>
                                            @if($debe)
                                                <span>Saldo <strong class="text-danger">{{ $L($cita->saldo_pendiente) }}</strong></span>
                                            @endif
                                        @elseif($cita->abono > 0)
                                            <span>Había abonado <strong>{{ $L($cita->abono) }}</strong></span>
                                        @endif
                                    </div>
                                </div>

                                <div class="acciones">
                                    @if($debe)
                                        <a href="{{ route('citas.abonar', $cita) }}" class="btn btn-sm btn-outline-success" title="Abonar">
                                            <i class="fa-solid fa-money-bill-wave"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('citas.abonar', $cita) }}" class="btn btn-sm btn-outline-secondary" title="Pagos">
                                            <i class="fa-solid fa-receipt"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('citas.edit', $cita->id) }}" class="btn btn-sm btn-outline-primary" title="Ver / editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="{{ route('citas.pdf', $cita->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="PDF">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 px-3">
                                <i class="{{ $icono }} text-primary fs-2 mb-3"></i>
                                <h6 class="mb-1">{{ $buscar ? 'No hay resultados para «' . $buscar . '»' : $vacios[$clave] }}</h6>
                                <p class="text-muted small mb-0">{{ $explicacion }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    // Recuerda la pestaña en la dirección, para que al volver se abra la misma
    document.querySelectorAll('.pestanas-historial [data-pestana]').forEach((boton) => {
        boton.addEventListener('shown.bs.tab', () => {
            const url = new URL(window.location);
            url.searchParams.set('pestana', boton.dataset.pestana);
            history.replaceState(null, '', url);
            document.querySelector('form input[name="pestana"]').value = boton.dataset.pestana;
        });
    });
</script>

@endsection
