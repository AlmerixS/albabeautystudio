@extends('layouts.app')

@section('title', 'Reportes contables')

@section('content')

<style>
    :root {
        --verde: #2f8a5f;
        --verde-suave: #edf7f1;
        --verde-borde: #d3ebdd;
        --rojo: #b05450;
        --rojo-suave: #fbf0ef;
        --rojo-borde: #f1d9d7;
        --rosa: #c4577d;
        --texto: #3a3a3a;
        --gris: #8a8f94;
    }

    .reportes-container {
        padding: 30px;
        background: #f7f8f7;
        min-height: 100vh;
        color: var(--texto);
    }

    .reportes-header {
        background: linear-gradient(135deg, #ffffff, #f3faf6);
        border-radius: 20px;
        padding: 26px 30px;
        margin-bottom: 20px;
        border: 1px solid #e3efe8;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
    }

    .reportes-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .btn-descarga {
        border-radius: 10px;
        font-weight: 600;
        padding: 9px 16px;
        font-size: 14px;
    }

    .btn-pdf {
        background: var(--rojo-suave);
        color: var(--rojo);
        border: 1px solid var(--rojo-borde);
    }

    .btn-pdf:hover {
        background: #f6e3e1;
        color: var(--rojo);
    }

    .btn-excel {
        background: var(--verde-suave);
        color: var(--verde);
        border: 1px solid var(--verde-borde);
    }

    .btn-excel:hover {
        background: #e1f1e8;
        color: var(--verde);
    }

    /* Filtros de período */
    .barra-periodo {
        background: white;
        border-radius: 16px;
        border: 1px solid #eceeed;
        padding: 14px 16px;
        margin-bottom: 18px;
    }

    .periodo-pill {
        border: 1px solid #e3e6e4;
        background: white;
        color: #666;
        border-radius: 50px;
        padding: 6px 14px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    @media (hover: hover) and (pointer: fine) {
        .periodo-pill:hover {
            border-color: var(--verde-borde);
            color: var(--verde);
        }
    }

    .periodo-pill.activo {
        background: var(--verde-suave);
        border-color: var(--verde-borde);
        color: var(--verde);
    }

    .barra-periodo .form-control {
        border-radius: 10px;
        font-size: 14px;
        max-width: 160px;
    }

    .etiqueta-periodo {
        color: var(--gris);
        font-size: 13.5px;
    }

    /* Secciones */
    .secciones {
        display: inline-flex;
        background: #eef1ef;
        border-radius: 12px;
        padding: 4px;
        margin-bottom: 20px;
    }

    .secciones a {
        padding: 8px 18px;
        border-radius: 9px;
        color: #6b7370;
        font-weight: 600;
        text-decoration: none;
        font-size: 14.5px;
    }

    .secciones a.activa {
        background: white;
        color: var(--texto);
        box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
    }

    /*
     * Al cambiar de pestaña o de período, la "pastilla" activa se desliza
     * de la opción anterior a la nueva (transición entre páginas del
     * navegador). En navegadores sin soporte, simplemente cambia.
     */
    .secciones a.activa {
        view-transition-name: reportes-pestana;
    }

    .periodo-pill.activo {
        view-transition-name: reportes-periodo;
    }

    .secciones {
        view-transition-name: reportes-pestanas;
    }

    ::view-transition-group(reportes-pestana),
    ::view-transition-group(reportes-periodo) {
        animation-duration: .34s;
        animation-timing-function: var(--alba-ease-hoja);
    }

    ::view-transition-old(reportes-pestana),
    ::view-transition-new(reportes-pestana),
    ::view-transition-old(reportes-periodo),
    ::view-transition-new(reportes-periodo) {
        height: 100%;
        animation-duration: .2s;
    }

    @media (hover: hover) and (pointer: fine) {
        .secciones a:not(.activa):hover {
            color: var(--texto);
        }
    }

    /* Tarjetas de cifras */
    .kpi {
        border-radius: 16px;
        padding: 16px 18px;
        height: 100%;
        background: white;
        border: 1px solid #eceeed;
    }

    .kpi small {
        display: block;
        color: var(--gris);
        font-size: 12.5px;
        margin-bottom: 2px;
    }

    .kpi {
        container-type: inline-size;
    }

    /* La cifra nunca se parte en dos líneas: se achica según el ancho de la tarjeta */
    .kpi strong {
        display: block;
        font-size: clamp(16px, 11cqi, 21px);
        font-weight: 700;
        letter-spacing: -.015em;
        white-space: nowrap;
    }

    .kpi .detalle {
        font-size: 12.5px;
        color: var(--gris);
        margin-top: 2px;
    }

    .kpi.verde {
        background: var(--verde-suave);
        border-color: var(--verde-borde);
    }

    .kpi.verde strong {
        color: var(--verde);
    }

    .kpi.rojo {
        background: var(--rojo-suave);
        border-color: var(--rojo-borde);
    }

    .kpi.rojo strong {
        color: var(--rojo);
    }

    .kpi-icono {
        float: right;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, .7);
        font-size: 15px;
    }

    .kpi.verde .kpi-icono { color: var(--verde); }
    .kpi.rojo .kpi-icono { color: var(--rojo); }

    /* Paneles */
    .panel {
        background: white;
        border-radius: 18px;
        border: 1px solid #eceeed;
        padding: 20px;
        height: 100%;
    }

    .panel-titulo {
        font-size: 13px;
        font-weight: 700;
        color: #6b7370;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 14px;
    }

    .tabla-reporte {
        width: 100%;
        font-size: 14px;
        border-collapse: collapse;
    }

    .tabla-reporte th {
        font-size: 11.5px;
        text-transform: uppercase;
        color: var(--gris);
        font-weight: 700;
        padding: 9px 8px;
        border-bottom: 1px solid #eceeed;
        white-space: nowrap;
    }

    .tabla-reporte td {
        padding: 10px 8px;
        border-bottom: 1px solid #f4f5f4;
        vertical-align: middle;
    }

    .tabla-reporte tfoot td {
        font-weight: 700;
        border-top: 2px solid #eceeed;
        border-bottom: 0;
    }

    .num {
        text-align: right;
        white-space: nowrap;
    }

    .positivo { color: var(--verde); }
    .negativo { color: var(--rojo); }

    .fila-dato {
        display: flex;
        justify-content: space-between;
        padding: 7px 0;
        border-bottom: 1px dashed #eef0ef;
        font-size: 14px;
    }

    .fila-dato:last-child {
        border-bottom: 0;
    }

    .barra-progreso {
        height: 7px;
        background: #eef1ef;
        border-radius: 10px;
        overflow: hidden;
        min-width: 90px;
    }

    .barra-progreso div {
        height: 100%;
        background: #8fcfab;
        border-radius: 10px;
    }

    .vacio {
        text-align: center;
        color: #aaa;
        padding: 30px 10px;
        font-size: 14px;
    }

    .estado-anulada {
        color: var(--rojo);
        background: var(--rojo-suave);
        border-radius: 6px;
        padding: 2px 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .link-suave {
        color: var(--rosa);
        text-decoration: none;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .reportes-container { padding: 14px; }
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    :root[data-bs-theme="dark"] {
        --verde: #67cb9c;
        --verde-suave: #233129;
        --rojo: #c07673;
        --rojo-suave: #342221;
        --rosa: #d17d9a;
        --texto: #d4d4d4;
        --gris: #a5a8ac;
    }

    [data-bs-theme="dark"] .reportes-container {
        background: #171817;
    }

    [data-bs-theme="dark"] .reportes-header {
        background: linear-gradient(135deg, #211f24, #223229);
        border: 1px solid #36433b;
    }

    [data-bs-theme="dark"] .btn-pdf:hover {
        background: #342221;
    }

    [data-bs-theme="dark"] .btn-excel:hover {
        background: #233129;
    }

    [data-bs-theme="dark"] .barra-periodo {
        background: #211f24;
        border: 1px solid #3a3c3b;
    }

    [data-bs-theme="dark"] .periodo-pill {
        border: 1px solid #3c3f3d;
        background: #211f24;
        color: #b4b4b4;
    }

    [data-bs-theme="dark"] .secciones {
        background: #151615;
    }

    [data-bs-theme="dark"] .secciones a {
        color: #afb5b3;
    }

    [data-bs-theme="dark"] .secciones a.activa {
        background: #211f24;
    }

    [data-bs-theme="dark"] .kpi {
        background: #211f24;
        border: 1px solid #3a3c3b;
    }

    [data-bs-theme="dark"] .kpi-icono {
        background: rgba(255, 255, 255, 0.084);
    }

    [data-bs-theme="dark"] .panel {
        background: #211f24;
        border: 1px solid #3a3c3b;
    }

    [data-bs-theme="dark"] .panel-titulo {
        color: #afb5b3;
    }

    [data-bs-theme="dark"] .tabla-reporte th {
        border-bottom: 1px solid #3a3c3b;
    }

    [data-bs-theme="dark"] .tabla-reporte td {
        border-bottom: 1px solid #383a38;
    }

    [data-bs-theme="dark"] .tabla-reporte tfoot td {
        border-top: 2px solid #3a3c3b;
    }

    [data-bs-theme="dark"] .fila-dato {
        border-bottom: 1px dashed #393c3a;
    }

    [data-bs-theme="dark"] .barra-progreso {
        background: #151615;
    }

    [data-bs-theme="dark"] .vacio {
        color: #a3a3a3;
    }
</style>

@php
    $L = fn ($v) => 'L. ' . number_format((float) $v, 2);
    $USD = fn ($v) => '$ ' . number_format((float) $v, 2);
    $signo = fn ($v) => (float) $v >= 0 ? 'positivo' : 'negativo';

    $v = $datos['ventas'];
    $c = $datos['compras'];
    $b = $datos['balance'];
    $inv = $datos['inventario'];

    $consulta = array_filter([
        'periodo' => $periodo['preset'],
        'desde' => $periodo['preset'] === 'personalizado' ? $periodo['desde']->format('Y-m-d') : null,
        'hasta' => $periodo['preset'] === 'personalizado' ? $periodo['hasta']->format('Y-m-d') : null,
    ]);

    $urlSeccion = fn ($s) => route('reportes.index', $consulta + ['seccion' => $s]);
    $urlPeriodo = fn ($p) => route('reportes.index', ['periodo' => $p, 'seccion' => $seccion]);
@endphp

<div class="reportes-container">

    {{-- Encabezado --}}
    <div class="reportes-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>📊 Reportes contables</h1>
            <p class="text-muted mb-0 mt-1">Ventas, compras y utilidad del negocio en un solo lugar.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reportes.pdf', $consulta + ['seccion' => $seccion]) }}" target="_blank" class="btn btn-descarga btn-pdf">
                <i class="fa-solid fa-file-pdf me-1"></i> Descargar PDF
            </a>
            <a href="{{ route('reportes.excel', $consulta + ['seccion' => $seccion]) }}" class="btn btn-descarga btn-excel">
                <i class="fa-solid fa-file-excel me-1"></i> Descargar Excel
            </a>
        </div>
    </div>

    {{-- Período --}}
    <div class="barra-periodo" x-data="{ personalizado: @js($periodo['preset'] === 'personalizado') }">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="fw-semibold small text-muted me-1"><i class="fa-regular fa-calendar me-1"></i> Período:</span>

            @foreach($periodos as $clave => $nombre)
                @if($clave === 'personalizado')
                    <button type="button" class="periodo-pill {{ $periodo['preset'] === 'personalizado' ? 'activo' : '' }}"
                            @click="personalizado = !personalizado">
                        {{ $nombre }}
                    </button>
                @else
                    <a href="{{ $urlPeriodo($clave) }}" class="periodo-pill {{ $periodo['preset'] === $clave ? 'activo' : '' }}">{{ $nombre }}</a>
                @endif
            @endforeach

            <span class="etiqueta-periodo ms-md-auto">
                <i class="fa-solid fa-calendar-check me-1"></i> {{ $periodo['etiqueta'] }}
            </span>
        </div>

        <div x-show="personalizado" x-cloak>
        <form method="GET" action="{{ route('reportes.index') }}" class="d-flex flex-wrap align-items-end gap-2 mt-3">
            <input type="hidden" name="periodo" value="personalizado">
            <input type="hidden" name="seccion" value="{{ $seccion }}">
            <div>
                <label class="small text-muted d-block mb-1" for="desde">Desde</label>
                <input type="date" id="desde" name="desde" class="form-control" value="{{ $periodo['desde']->format('Y-m-d') }}" required>
            </div>
            <div>
                <label class="small text-muted d-block mb-1" for="hasta">Hasta</label>
                <input type="date" id="hasta" name="hasta" class="form-control" value="{{ $periodo['hasta']->format('Y-m-d') }}" required>
            </div>
            <button type="submit" class="btn btn-descarga btn-excel">
                <i class="fa-solid fa-check me-1"></i> Aplicar
            </button>
        </form>
        </div>
    </div>

    {{-- Secciones --}}
    <div class="secciones">
        @foreach($secciones as $clave => $nombre)
            <a href="{{ $urlSeccion($clave) }}" class="{{ $seccion === $clave ? 'activa' : '' }}">
                <i class="fa-solid {{ ['resumen' => 'fa-chart-line', 'ventas' => 'fa-cash-register', 'compras' => 'fa-plane-departure'][$clave] }} me-1"></i>
                {{ $nombre }}
            </a>
        @endforeach
    </div>

    {{-- ============================ RESUMEN ============================ --}}
    @if($seccion === 'resumen')
        <div class="row g-3 mb-3">
            <div class="col-6 col-xl">
                <div class="kpi verde">
                    <span class="kpi-icono"><i class="fa-solid fa-arrow-trend-up"></i></span>
                    <small>Ingresos por ventas</small>
                    <strong>{{ $L($v['ingresos']) }}</strong>
                    <div class="detalle">{{ $v['cantidad'] }} venta(s) · {{ $v['unidades'] }} unid.</div>
                </div>
            </div>
            <div class="col-6 col-xl">
                <div class="kpi rojo">
                    <span class="kpi-icono"><i class="fa-solid fa-box-open"></i></span>
                    <small>Costo de lo vendido</small>
                    <strong>{{ $L($v['costo']) }}</strong>
                    <div class="detalle">Lo que costaron esas unidades</div>
                </div>
            </div>
            <div class="col-6 col-xl">
                <div class="kpi verde">
                    <span class="kpi-icono"><i class="fa-solid fa-sack-dollar"></i></span>
                    <small>Utilidad</small>
                    <strong>{{ $L($v['utilidad']) }}</strong>
                    <div class="detalle">Margen {{ $v['margen'] }} %</div>
                </div>
            </div>
            <div class="col-6 col-xl">
                <div class="kpi rojo">
                    <span class="kpi-icono"><i class="fa-solid fa-plane-departure"></i></span>
                    <small>Invertido en compras</small>
                    <strong>{{ $L($c['costo']) }}</strong>
                    <div class="detalle">{{ $c['viajes'] }} viaje(s) · {{ $USD($c['usd_neto']) }}</div>
                </div>
            </div>
            <div class="col-12 col-xl">
                <div class="kpi {{ $b['resultado'] >= 0 ? 'verde' : 'rojo' }}">
                    <span class="kpi-icono"><i class="fa-solid fa-scale-balanced"></i></span>
                    <small>Balance del período</small>
                    <strong>{{ $L($b['resultado']) }}</strong>
                    <div class="detalle">Entradas por ventas − salidas por compras</div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12 col-xl-8">
                <div class="panel">
                    <div class="panel-titulo">
                        <i class="fa-solid fa-chart-column me-1"></i>
                        Ventas, costo y compras {{ $datos['serie']['agrupado'] === 'mes' ? 'por mes' : 'por día' }}
                    </div>
                    <div style="height: 300px">
                        <canvas id="graficaSerie"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="panel">
                    <div class="panel-titulo"><i class="fa-solid fa-warehouse me-1"></i> Inventario actual</div>
                    <div class="fila-dato"><span>Unidades en existencia</span><strong>{{ number_format($inv['unidades']) }}</strong></div>
                    <div class="fila-dato"><span>Valor a costo</span><strong class="negativo">{{ $L($inv['costo']) }}</strong></div>
                    <div class="fila-dato"><span>Valor a precio sugerido</span><strong class="positivo">{{ $L($inv['venta']) }}</strong></div>
                    <div class="fila-dato"><span>Utilidad posible</span><strong class="positivo">{{ $L($inv['venta'] - $inv['costo']) }}</strong></div>

                    <div class="panel-titulo mt-4"><i class="fa-solid fa-circle-info me-1"></i> Otros datos del período</div>
                    <div class="fila-dato"><span>Venta promedio</span><strong>{{ $L($v['promedio']) }}</strong></div>
                    <div class="fila-dato"><span>Descuentos y rebajas</span><strong class="negativo">{{ $L($v['descuentos']) }}</strong></div>
                    <div class="fila-dato">
                        <span>Ventas anuladas</span>
                        <strong>{{ $v['anuladas'] }} @if($v['anuladas'])<small class="text-muted fw-normal">({{ $L($v['anuladas_monto']) }})</small>@endif</strong>
                    </div>
                    @foreach($datos['formas_pago'] as $forma)
                        <div class="fila-dato"><span>Cobrado en {{ mb_strtolower($forma->nombre) }}</span><strong>{{ $L($forma->total) }}</strong></div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-xl-6">
                <div class="panel">
                    <div class="panel-titulo"><i class="fa-solid fa-layer-group me-1"></i> Ventas por categoría</div>
                    @include('reportes._categorias_ventas')
                </div>
            </div>
            <div class="col-12 col-xl-6">
                <div class="panel">
                    <div class="panel-titulo"><i class="fa-solid fa-trophy me-1"></i> Productos más vendidos</div>
                    @include('reportes._top_productos')
                </div>
            </div>
        </div>
    @endif

    {{-- ============================ VENTAS ============================ --}}
    @if($seccion === 'ventas')
        <div class="row g-3 mb-3">
            <div class="col-6 col-lg">
                <div class="kpi"><small>Ventas</small><strong>{{ $v['cantidad'] }}</strong><div class="detalle">{{ $v['unidades'] }} unidades</div></div>
            </div>
            <div class="col-6 col-lg">
                <div class="kpi verde"><small>Ingresos</small><strong>{{ $L($v['ingresos']) }}</strong><div class="detalle">Promedio {{ $L($v['promedio']) }}</div></div>
            </div>
            <div class="col-6 col-lg">
                <div class="kpi rojo"><small>Costo de lo vendido</small><strong>{{ $L($v['costo']) }}</strong></div>
            </div>
            <div class="col-6 col-lg">
                <div class="kpi verde"><small>Utilidad</small><strong>{{ $L($v['utilidad']) }}</strong><div class="detalle">Margen {{ $v['margen'] }} %</div></div>
            </div>
            <div class="col-12 col-lg">
                <div class="kpi rojo"><small>Descuentos y rebajas</small><strong>{{ $L($v['descuentos']) }}</strong><div class="detalle">{{ $v['anuladas'] }} venta(s) anulada(s)</div></div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12 col-xl-6">
                <div class="panel">
                    <div class="panel-titulo"><i class="fa-solid fa-layer-group me-1"></i> Por categoría</div>
                    @include('reportes._categorias_ventas')
                </div>
            </div>
            <div class="col-12 col-xl-6">
                <div class="panel">
                    <div class="panel-titulo"><i class="fa-solid fa-trophy me-1"></i> Productos más vendidos</div>
                    @include('reportes._top_productos')
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-titulo"><i class="fa-solid fa-list me-1"></i> Detalle de ventas del período</div>
            @if($datos['listado_ventas']->isEmpty())
                <div class="vacio">No hay ventas en este período.</div>
            @else
                <div class="table-responsive">
                    <table class="tabla-reporte">
                        <thead>
                            <tr>
                                <th>Venta</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Pago</th>
                                <th class="num">Unid.</th>
                                <th class="num">Descuento</th>
                                <th class="num">Total</th>
                                <th class="num">Costo</th>
                                <th class="num">Utilidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datos['listado_ventas'] as $venta)
                                <tr class="{{ $venta->anulada ? 'text-muted' : '' }}">
                                    <td>
                                        <a href="{{ route('ventas.show', $venta) }}" class="link-suave">{{ $venta->numero }}</a>
                                        @if($venta->anulada)<span class="estado-anulada ms-1">Anulada</span>@endif
                                    </td>
                                    <td class="text-nowrap">{{ $venta->fecha->format('d/m/Y h:i A') }}</td>
                                    <td>{{ $venta->nombre_cliente }}</td>
                                    <td>{{ $venta->forma_pago }}</td>
                                    <td class="num">{{ $venta->detalles->sum('cantidad') }}</td>
                                    <td class="num">{{ (float) $venta->descuento > 0 ? $L($venta->descuento) : '—' }}</td>
                                    <td class="num fw-semibold">{{ $L($venta->total) }}</td>
                                    <td class="num negativo">{{ $venta->anulada ? '—' : $L($venta->costo) }}</td>
                                    <td class="num {{ $venta->anulada ? '' : $signo($venta->utilidad) }}">{{ $venta->anulada ? '—' : $L($venta->utilidad) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4">Total (sin anuladas)</td>
                                <td class="num">{{ $v['unidades'] }}</td>
                                <td></td>
                                <td class="num">{{ $L($v['ingresos']) }}</td>
                                <td class="num negativo">{{ $L($v['costo']) }}</td>
                                <td class="num {{ $signo($v['utilidad']) }}">{{ $L($v['utilidad']) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    @endif

    {{-- ============================ COMPRAS ============================ --}}
    @if($seccion === 'compras')
        <div class="row g-3 mb-3">
            <div class="col-6 col-lg">
                <div class="kpi"><small>Viajes</small><strong>{{ $c['viajes'] }}</strong><div class="detalle">{{ $c['productos'] }} productos · {{ $c['unidades'] }} unid.</div></div>
            </div>
            <div class="col-6 col-lg">
                <div class="kpi rojo"><small>Invertido en dólares</small><strong>{{ $USD($c['usd_neto']) }}</strong><div class="detalle">Sin impuesto: {{ $USD($c['usd']) }}</div></div>
            </div>
            <div class="col-6 col-lg">
                <div class="kpi rojo"><small>Costo total en lempiras</small><strong>{{ $L($c['costo']) }}</strong><div class="detalle">Con impuesto, dólar y gastos</div></div>
            </div>
            <div class="col-6 col-lg">
                <div class="kpi verde"><small>Venta esperada</small><strong>{{ $L($c['venta_esperada']) }}</strong><div class="detalle">Si se vende todo al sugerido</div></div>
            </div>
            <div class="col-12 col-lg">
                <div class="kpi verde"><small>Utilidad esperada</small><strong>{{ $L($c['utilidad_esperada']) }}</strong></div>
            </div>
        </div>

        <div class="panel mb-3">
            <div class="panel-titulo"><i class="fa-solid fa-plane-departure me-1"></i> Viajes del período y cuánto se ha recuperado</div>
            @if($datos['viajes']->isEmpty())
                <div class="vacio">No hay viajes de compra en este período.</div>
            @else
                <div class="table-responsive">
                    <table class="tabla-reporte">
                        <thead>
                            <tr>
                                <th>Viaje</th>
                                <th>Fecha</th>
                                <th class="num">Dólar</th>
                                <th class="num">Unid.</th>
                                <th class="num">Invertido</th>
                                <th class="num">Vendidas</th>
                                <th class="num">Ingresos</th>
                                <th class="num">Utilidad</th>
                                <th>Inversión recuperada</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datos['viajes'] as $viaje)
                                <tr>
                                    <td>
                                        <a href="{{ route('compras.show', $viaje->compra) }}" class="link-suave">{{ $viaje->compra->nombre }}</a>
                                        <div class="small text-muted">{{ $viaje->compra->ciudad ?: $viaje->compra->pais }}</div>
                                    </td>
                                    <td class="text-nowrap">{{ $viaje->compra->fecha->format('d/m/Y') }}</td>
                                    <td class="num">{{ (float) $viaje->compra->tipo_cambio }}</td>
                                    <td class="num">{{ $viaje->unidades }}</td>
                                    <td class="num negativo">{{ $L($viaje->costo) }}</td>
                                    <td class="num">{{ $viaje->vendidas }} <small class="text-muted">({{ $viaje->porcentaje_vendido }}%)</small></td>
                                    <td class="num positivo">{{ $L($viaje->ingresos) }}</td>
                                    <td class="num {{ $signo($viaje->utilidad) }}">{{ $L($viaje->utilidad) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="barra-progreso flex-grow-1"><div style="width: {{ min(100, $viaje->recuperado) }}%"></div></div>
                                            <small class="fw-semibold">{{ $viaje->recuperado }}%</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <small class="text-muted d-block mt-2">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    "Inversión recuperada" compara lo cobrado por las unidades de cada viaje (ventas hasta hoy) con lo que costó el viaje. Al llegar a 100 % el viaje ya se pagó solo.
                </small>
            @endif
        </div>

        <div class="panel">
            <div class="panel-titulo"><i class="fa-solid fa-layer-group me-1"></i> Compras por categoría</div>
            @if($datos['categorias_compras']->isEmpty())
                <div class="vacio">Sin compras en este período.</div>
            @else
                <div class="table-responsive">
                    <table class="tabla-reporte">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th class="num">Unidades</th>
                                <th class="num">Dólares</th>
                                <th class="num">Costo L</th>
                                <th class="num">Venta esperada</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datos['categorias_compras'] as $cat)
                                <tr>
                                    <td>{{ $cat->nombre }}</td>
                                    <td class="num">{{ $cat->unidades }}</td>
                                    <td class="num">{{ $USD($cat->usd) }}</td>
                                    <td class="num negativo">{{ $L($cat->costo) }}</td>
                                    <td class="num positivo">{{ $L($cat->venta_esperada) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
</div>

@if($seccion === 'resumen')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const serie = @js($datos['serie']);
            const lempiras = (v) => 'L. ' + Number(v).toLocaleString('es-HN', { maximumFractionDigits: 0 });

            new Chart(document.getElementById('graficaSerie'), {
                data: {
                    labels: serie.etiquetas,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Ingresos',
                            data: serie.ingresos,
                            backgroundColor: 'rgba(111, 191, 148, 0.55)',
                            borderColor: 'rgba(78, 160, 116, 0.9)',
                            borderWidth: 1,
                            borderRadius: 6,
                        },
                        {
                            type: 'bar',
                            label: 'Costo de lo vendido',
                            data: serie.costo,
                            backgroundColor: 'rgba(224, 150, 146, 0.45)',
                            borderColor: 'rgba(196, 110, 105, 0.85)',
                            borderWidth: 1,
                            borderRadius: 6,
                        },
                        {
                            type: 'line',
                            label: 'Compras (viajes)',
                            data: serie.compras,
                            borderColor: 'rgba(176, 84, 80, 0.7)',
                            backgroundColor: 'rgba(176, 84, 80, 0.7)',
                            borderDash: [5, 4],
                            tension: .3,
                            pointRadius: 3,
                        },
                        {
                            type: 'line',
                            label: 'Utilidad',
                            data: serie.utilidad,
                            borderColor: 'rgba(47, 138, 95, 0.9)',
                            backgroundColor: 'rgba(47, 138, 95, 0.9)',
                            tension: .3,
                            pointRadius: 3,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true } },
                        tooltip: { callbacks: { label: (c) => c.dataset.label + ': ' + lempiras(c.parsed.y) } },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { callback: lempiras }, grid: { color: '#f0f2f1' } },
                    },
                },
            });
        });
    </script>
@endif

@endsection
