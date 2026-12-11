@extends('layouts.app')

@section('title', 'Ventas')

@section('content')

<style>
    .ventas-container {
        padding: 35px;
        background: #f8f9fa;
        min-height: 100vh;
    }

    .ventas-header {
        background: linear-gradient(135deg, #ffffff, #fdf5f8);
        border-radius: 20px;
        padding: 28px 30px;
        margin-bottom: 22px;
        border: 1px solid #f1dce3;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .ventas-header h1 {
        margin: 0;
        color: #333;
        font-size: 30px;
        font-weight: 700;
    }

    .ventas-header p {
        margin: 8px 0 0;
        color: #777;
    }

    .btn-rosa {
        background: #d96b91;
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        padding: 11px 20px;
    }

    .btn-rosa:hover {
        background: #c4577d;
        color: white;
    }

    .resumen-ventas {
        border-radius: 16px;
        padding: 14px 16px;
        height: 100%;
        background: white;
        border: 1px solid #f1dce3;
    }

    .resumen-ventas.destacado {
        background: #fdf5f8;
    }

    .resumen-ventas small {
        display: block;
        color: #888;
        font-size: 12.5px;
    }

    .resumen-ventas strong {
        font-size: 20px;
        color: #333;
    }

    .ventas-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        border: 1px solid #eee;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .filtros label {
        font-size: 12px;
        font-weight: 700;
        color: #888;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .filtros .form-control,
    .filtros .form-select {
        border-radius: 10px;
        font-size: 14px;
    }

    .tabla-ventas {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla-ventas thead th {
        background: #fdf5f8;
        color: #666;
        font-size: 12.5px;
        font-weight: 700;
        padding: 13px 12px;
        border-bottom: 1px solid #f0dce3;
        white-space: nowrap;
    }

    .tabla-ventas tbody td {
        padding: 13px 12px;
        border-bottom: 1px solid #f1f1f1;
        font-size: 14px;
        vertical-align: middle;
    }

    .tabla-ventas tbody tr:hover {
        background: #fff9fb;
    }

    .tabla-ventas tr.anulada td {
        color: #aaa;
    }

    .num {
        text-align: right;
        white-space: nowrap;
    }

    .numero-venta {
        font-weight: 700;
        color: #c4577d;
        text-decoration: none;
    }

    .productos-venta {
        color: #666;
        font-size: 13px;
        max-width: 320px;
    }

    .estado {
        border-radius: 8px;
        padding: 4px 9px;
        font-size: 12px;
        font-weight: 600;
    }

    .estado.completada { background: #e8f7ee; color: #2e8b57; }
    .estado.anulada { background: #fbeaea; color: #c44b4b; }

    .sin-ventas {
        text-align: center;
        padding: 60px 20px;
        color: #888;
    }

    @media (max-width: 768px) {
        .ventas-container { padding: 16px; }
        .ventas-card { padding: 15px; }
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .ventas-container {
        background: #16181a;
    }

    [data-bs-theme="dark"] .ventas-header {
        background: linear-gradient(135deg, #211f24, #342128);
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .ventas-header h1 {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .ventas-header p {
        color: #b0b0b0;
    }

    [data-bs-theme="dark"] .resumen-ventas {
        background: #211f24;
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .resumen-ventas.destacado {
        background: #342128;
    }

    [data-bs-theme="dark"] .resumen-ventas small {
        color: #acacac;
    }

    [data-bs-theme="dark"] .resumen-ventas strong {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .ventas-card {
        background: #211f24;
        border: 1px solid #3b3b3b;
    }

    [data-bs-theme="dark"] .filtros label {
        color: #acacac;
    }

    [data-bs-theme="dark"] .tabla-ventas thead th {
        background: #342128;
        color: #b4b4b4;
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .tabla-ventas tbody td {
        border-bottom: 1px solid #3a3a3a;
    }

    [data-bs-theme="dark"] .tabla-ventas tbody tr:hover {
        background: #342127;
    }

    [data-bs-theme="dark"] .tabla-ventas tr.anulada td {
        color: #a3a3a3;
    }

    [data-bs-theme="dark"] .numero-venta {
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .productos-venta {
        color: #b4b4b4;
    }

    [data-bs-theme="dark"] .estado.completada {
        background: #213328;
        color: #8cd9ae;
    }

    [data-bs-theme="dark"] .estado.anulada {
        background: #342121;
        color: #d98c8c;
    }

    [data-bs-theme="dark"] .sin-ventas {
        color: #acacac;
    }
</style>

@php
    $L = fn ($v) => 'L. ' . number_format((float) $v, 2);
@endphp

<div class="ventas-container">

    <div class="ventas-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>🛍️ Ventas</h1>
            <p>Historial de ventas, con su utilidad según el costo de cada viaje.</p>
        </div>
        <a href="{{ route('ventas.create') }}" class="btn btn-rosa">
            <i class="fa-solid fa-plus me-1"></i> Registrar venta
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Resumen (ventas completadas según los filtros) --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="resumen-ventas">
                <small>Ventas</small>
                <strong>{{ $resumen['ventas'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="resumen-ventas destacado">
                <small>Total vendido</small>
                <strong style="color:#c4577d">{{ $L($resumen['total']) }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="resumen-ventas">
                <small>Costo de lo vendido</small>
                <strong>{{ $L($resumen['costo']) }}</strong>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="resumen-ventas">
                <small>Utilidad</small>
                <strong class="text-success">{{ $L($resumen['utilidad']) }}</strong>
            </div>
        </div>
        <div class="col-12 col-lg">
            <div class="resumen-ventas">
                <small>Venta promedio</small>
                <strong>{{ $L($resumen['promedio']) }}</strong>
            </div>
        </div>
    </div>

    <div class="ventas-card">

        <form method="GET" action="{{ route('ventas.index') }}" class="filtros mb-4" id="formFiltros">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="buscar">Buscar</label>
                    <input type="text" id="buscar" name="buscar" class="form-control"
                           placeholder="N.º de venta, cliente o producto..." value="{{ $filtros['buscar'] ?? '' }}">
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="desde">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-control auto-filtrar" value="{{ $filtros['desde'] ?? '' }}">
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="hasta">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control auto-filtrar" value="{{ $filtros['hasta'] ?? '' }}">
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="forma_pago">Pago</label>
                    <select id="forma_pago" name="forma_pago" class="form-select auto-filtrar">
                        <option value="">Todos</option>
                        @foreach($formasPago as $forma)
                            <option value="{{ $forma }}" @selected(($filtros['forma_pago'] ?? '') === $forma)>{{ $forma }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" class="form-select auto-filtrar">
                        <option value="">Todas</option>
                        <option value="completada" @selected(($filtros['estado'] ?? '') === 'completada')>Completadas</option>
                        <option value="anulada" @selected(($filtros['estado'] ?? '') === 'anulada')>Anuladas</option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-rosa py-2">
                        <i class="fa-solid fa-filter me-1"></i> Filtrar
                    </button>
                    @if($filtrosActivos > 0)
                        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
                            <i class="fa-solid fa-xmark me-1"></i> Quitar filtros ({{ $filtrosActivos }})
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="tabla-ventas">
                <thead>
                    <tr>
                        <th>Venta</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Productos</th>
                        <th>Pago</th>
                        <th class="num">Total</th>
                        <th class="num">Utilidad</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr class="{{ $venta->anulada ? 'anulada' : '' }}">
                            <td>
                                <a href="{{ route('ventas.show', $venta) }}" class="numero-venta">{{ $venta->numero }}</a>
                            </td>
                            <td class="text-nowrap">{{ $venta->fecha->format('d/m/Y h:i A') }}</td>
                            <td>{{ $venta->nombre_cliente }}</td>
                            <td>
                                <div class="productos-venta">
                                    {{ $venta->detalles->map(fn ($d) => $d->producto->nombre . ' ×' . $d->cantidad)->implode(', ') }}
                                </div>
                            </td>
                            <td>{{ $venta->forma_pago }}</td>
                            <td class="num fw-semibold">{{ $L($venta->total) }}</td>
                            <td class="num {{ $venta->anulada ? '' : ($venta->utilidad < 0 ? 'text-danger' : 'text-success') }}">
                                {{ $venta->anulada ? '—' : $L($venta->utilidad) }}
                            </td>
                            <td><span class="estado {{ $venta->estado }}">{{ ucfirst($venta->estado) }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('ventas.show', $venta) }}" class="btn btn-sm btn-outline-secondary" title="Ver detalle">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                @unless($venta->anulada)
                                    <a href="{{ route('ventas.comprobante', $venta) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Comprobante">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="sin-ventas">
                                    <div style="font-size:45px">🛍️</div>
                                    @if($filtrosActivos > 0)
                                        <h5>Ninguna venta coincide con los filtros</h5>
                                    @else
                                        <h5>No hay ventas registradas</h5>
                                        <p>Cuando registres una venta aparecerá aquí.</p>
                                        <a href="{{ route('ventas.create') }}" class="btn btn-rosa">Registrar la primera venta</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ventas->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $ventas->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    const formFiltros = document.getElementById('formFiltros');

    function enviarFiltros() {
        formFiltros.querySelectorAll('input, select').forEach(function (campo) {
            campo.disabled = campo.value === '';
        });
        formFiltros.submit();
    }

    formFiltros.addEventListener('submit', function (e) {
        e.preventDefault();
        enviarFiltros();
    });

    formFiltros.querySelectorAll('.auto-filtrar').forEach(function (campo) {
        campo.addEventListener('change', enviarFiltros);
    });
</script>

@endsection
