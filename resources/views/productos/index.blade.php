@extends('layouts.app')

@section('title', 'Inventario de productos')

@section('content')

<style>
    .productos-container {
        padding: 35px;
        background: #f8f9fa;
        min-height: 100vh;
    }

    .productos-header {
        background: linear-gradient(135deg, #ffffff, #fdf5f8);
        border-radius: 20px;
        padding: 28px 30px;
        margin-bottom: 22px;
        border: 1px solid #f1dce3;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .productos-header h1 {
        margin: 0;
        color: #333;
        font-size: 30px;
        font-weight: 700;
    }

    .productos-header p {
        margin: 8px 0 0;
        color: #777;
        font-size: 15px;
    }

    .productos-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        border: 1px solid #eee;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    /* Resumen */
    .resumen-inventario {
        border-radius: 16px;
        padding: 14px 16px;
        height: 100%;
        background: white;
        border: 1px solid #f1dce3;
    }

    .resumen-inventario small {
        display: block;
        color: #888;
        font-size: 12.5px;
    }

    .resumen-inventario strong {
        font-size: 20px;
        color: #333;
    }

    .resumen-inventario.destacado {
        background: #fdf5f8;
    }

    .alerta-stock {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .alerta-stock.agotado {
        background: #fbeaea;
        color: #c44b4b;
    }

    .alerta-stock.bajo {
        background: #fff4d6;
        color: #a3700b;
    }

    /* Filtros */
    .filtros-inventario label {
        font-size: 12px;
        font-weight: 700;
        color: #888;
        text-transform: uppercase;
        letter-spacing: .3px;
        margin-bottom: 4px;
    }

    .filtros-inventario .form-control,
    .filtros-inventario .form-select {
        border-radius: 10px;
        font-size: 14px;
    }

    .filtros-inventario .form-control:focus,
    .filtros-inventario .form-select:focus {
        border-color: #d96b91;
        box-shadow: 0 0 0 3px rgba(217, 107, 145, 0.12);
    }

    .btn-rosa {
        background: #d96b91;
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-rosa:hover {
        background: #c4577d;
        color: white;
    }

    .selector-vista {
        display: inline-flex;
        background: #f4e9ed;
        border-radius: 12px;
        padding: 4px;
    }

    .selector-vista a {
        padding: 7px 14px;
        border-radius: 9px;
        color: #9d536e;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
    }

    .selector-vista a.activa {
        background: white;
        color: #c4577d;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
    }

    /* Tabla */
    .tabla-productos {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla-productos thead th {
        background: #fdf5f8;
        color: #666;
        font-size: 12.5px;
        font-weight: 700;
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #f0dce3;
        white-space: nowrap;
    }

    .tabla-productos tbody td {
        padding: 13px 12px;
        border-bottom: 1px solid #f1f1f1;
        color: #444;
        font-size: 14px;
        vertical-align: middle;
    }

    .tabla-productos tbody tr.fila-principal:hover {
        background: #fff9fb;
    }

    .tabla-productos .num {
        text-align: right;
        white-space: nowrap;
    }

    .producto-nombre {
        font-weight: 600;
        color: #333;
    }

    .producto-marca {
        color: #999;
        font-size: 12.5px;
    }

    .badge-categoria {
        background: #f4e9ed;
        color: #9d536e;
        padding: 4px 8px;
        border-radius: 7px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-existencia {
        display: inline-block;
        min-width: 42px;
        text-align: center;
        padding: 5px 9px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
    }

    .badge-existencia.ok { background: #e8f7ee; color: #2e8b57; }
    .badge-existencia.bajo { background: #fff4d6; color: #a3700b; }
    .badge-existencia.agotado { background: #fbeaea; color: #c44b4b; }

    .link-viaje {
        color: #c4577d;
        text-decoration: none;
        font-weight: 600;
    }

    .link-viaje:hover {
        text-decoration: underline;
    }

    .btn-lotes {
        border: 1px solid #f0dce3;
        background: white;
        color: #9d536e;
        border-radius: 8px;
        padding: 4px 9px;
        font-size: 12.5px;
        white-space: nowrap;
    }

    .btn-lotes.abierto {
        background: #f4e9ed;
    }

    .fila-lotes td {
        background: #fffafc;
        padding: 6px 12px 14px 42px !important;
    }

    .tabla-lotes {
        width: 100%;
        font-size: 13px;
    }

    .tabla-lotes th {
        color: #999;
        font-weight: 600;
        font-size: 11.5px;
        text-transform: uppercase;
        padding: 6px 8px;
        border-bottom: 1px solid #f0dce3;
    }

    .tabla-lotes td {
        padding: 7px 8px;
        border-bottom: 1px dashed #f1e4e9;
    }

    .sin-productos {
        text-align: center;
        padding: 60px 20px;
        color: #888;
    }

    @media (max-width: 768px) {
        .productos-container {
            padding: 16px;
        }

        .productos-card {
            padding: 15px;
        }
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .productos-container {
        background: #16181a;
    }

    [data-bs-theme="dark"] .productos-header {
        background: linear-gradient(135deg, #211f24, #342128);
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .productos-header h1 {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .productos-header p {
        color: #b0b0b0;
    }

    [data-bs-theme="dark"] .productos-card {
        background: #211f24;
        border: 1px solid #3b3b3b;
    }

    [data-bs-theme="dark"] .resumen-inventario {
        background: #211f24;
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .resumen-inventario small {
        color: #acacac;
    }

    [data-bs-theme="dark"] .resumen-inventario strong {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .resumen-inventario.destacado {
        background: #342128;
    }

    [data-bs-theme="dark"] .alerta-stock.agotado {
        background: #342121;
        color: #d98c8c;
    }

    [data-bs-theme="dark"] .alerta-stock.bajo {
        background: #342e21;
        color: #ecc579;
    }

    [data-bs-theme="dark"] .filtros-inventario label {
        color: #acacac;
    }

    [data-bs-theme="dark"] .selector-vista {
        background: #302428;
    }

    [data-bs-theme="dark"] .selector-vista a {
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .selector-vista a.activa {
        background: #211f24;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .tabla-productos thead th {
        background: #342128;
        color: #b4b4b4;
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .tabla-productos tbody td {
        border-bottom: 1px solid #3a3a3a;
        color: #d1d1d1;
    }

    [data-bs-theme="dark"] .tabla-productos tbody tr.fila-principal:hover {
        background: #342127;
    }

    [data-bs-theme="dark"] .producto-nombre {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .producto-marca {
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .badge-categoria {
        background: #302428;
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .badge-existencia.ok {
        background: #213328;
        color: #8cd9ae;
    }

    [data-bs-theme="dark"] .badge-existencia.bajo {
        background: #342e21;
        color: #ecc579;
    }

    [data-bs-theme="dark"] .badge-existencia.agotado {
        background: #342121;
        color: #d98c8c;
    }

    [data-bs-theme="dark"] .link-viaje {
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .btn-lotes {
        border: 1px solid #47333a;
        background: #211f24;
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .btn-lotes.abierto {
        background: #302428;
    }

    [data-bs-theme="dark"] .fila-lotes td {
        background: #1c1618;
    }

    [data-bs-theme="dark"] .tabla-lotes th {
        color: #a8a8a8;
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .tabla-lotes td {
        border-bottom: 1px dashed #43343a;
    }

    [data-bs-theme="dark"] .sin-productos {
        color: #acacac;
    }
</style>

@php
    $L = fn ($v) => 'L. ' . number_format((float) $v, 2);

    $estadoExistencia = fn ($n) => $n === 0 ? 'agotado' : ($n <= $stockBajo ? 'bajo' : 'ok');

    $urlCon = fn (array $cambios) => request()->fullUrlWithQuery($cambios + ['page' => null]);
@endphp

<div class="productos-container">

    {{-- ENCABEZADO --}}
    <div class="productos-header">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <h1>📦 Inventario de productos</h1>
                <p>Todos los productos de todos los viajes de compra, en un solo lugar.</p>
            </div>

            <div class="d-flex flex-wrap gap-2 align-self-md-center">
                @if($resumen['agotados'] > 0)
                    <a href="{{ $urlCon(['stock' => 'agotado']) }}" class="alerta-stock agotado">
                        <i class="fa-solid fa-circle-xmark"></i>
                        {{ $resumen['agotados'] }} agotado(s)
                    </a>
                @endif
                @if($resumen['bajos'] > 0)
                    <a href="{{ $urlCon(['stock' => 'bajo']) }}" class="alerta-stock bajo">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        {{ $resumen['bajos'] }} con stock bajo
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- RESUMEN (según los filtros) --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="resumen-inventario">
                <small>Productos</small>
                <strong>{{ $resumen['productos'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="resumen-inventario">
                <small>Unidades compradas</small>
                <strong>{{ $resumen['comprados'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="resumen-inventario">
                <small>Unidades vendidas</small>
                <strong>{{ $resumen['vendidos'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="resumen-inventario destacado">
                <small>En existencia</small>
                <strong style="color:#c4577d">{{ $resumen['existencia'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="resumen-inventario">
                <small>Inventario a costo</small>
                <strong>{{ $L($resumen['valor_costo']) }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="resumen-inventario">
                <small>Inventario a precio sugerido</small>
                <strong class="text-success">{{ $L($resumen['valor_venta']) }}</strong>
            </div>
        </div>
    </div>

    <div class="productos-card">

        {{-- FILTROS --}}
        <form method="GET" action="{{ route('productos.index') }}"
              class="filtros-inventario mb-4" id="formFiltros">
            <input type="hidden" name="vista" value="{{ $vista }}">

            <div class="row g-2">
                <div class="col-12 col-lg-4">
                    <label for="buscar">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="buscar" name="buscar" class="form-control"
                               placeholder="Nombre o marca..." value="{{ $filtros['buscar'] ?? '' }}">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" class="form-select auto-filtrar">
                        <option value="">Todas</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(($filtros['categoria'] ?? '') == $categoria->id)>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                        <option value="sin" @selected(($filtros['categoria'] ?? '') === 'sin')>Sin categoría</option>
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label for="marca">Marca</label>
                    <select id="marca" name="marca" class="form-select auto-filtrar">
                        <option value="">Todas</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca }}" @selected(($filtros['marca'] ?? '') === $marca)>{{ $marca }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-4">
                    <label for="viaje">Viaje</label>
                    <select id="viaje" name="viaje" class="form-select auto-filtrar">
                        <option value="">Todos los viajes</option>
                        @foreach($viajes as $viaje)
                            <option value="{{ $viaje->id }}" @selected(($filtros['viaje'] ?? '') == $viaje->id)>
                                {{ $viaje->nombre }} · {{ $viaje->fecha->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label for="desde">Viajes desde</label>
                    <input type="date" id="desde" name="desde" class="form-control auto-filtrar"
                           value="{{ $filtros['desde'] ?? '' }}">
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label for="hasta">Viajes hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control auto-filtrar"
                           value="{{ $filtros['hasta'] ?? '' }}">
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label for="stock">Existencia</label>
                    <select id="stock" name="stock" class="form-select auto-filtrar">
                        <option value="">Todas</option>
                        <option value="con" @selected(($filtros['stock'] ?? '') === 'con')>Con existencia</option>
                        <option value="bajo" @selected(($filtros['stock'] ?? '') === 'bajo')>Stock bajo (≤ {{ $stockBajo }})</option>
                        <option value="agotado" @selected(($filtros['stock'] ?? '') === 'agotado')>Agotados</option>
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label for="orden">Ordenar por</label>
                    <select id="orden" name="orden" class="form-select auto-filtrar">
                        <option value="nombre" @selected($orden === 'nombre')>Nombre (A-Z)</option>
                        <option value="existencia" @selected($orden === 'existencia')>Más existencia</option>
                        <option value="reciente" @selected($orden === 'reciente')>Compra más reciente</option>
                        <option value="valor" @selected($orden === 'valor')>Mayor valor en inventario</option>
                    </select>
                </div>

                <div class="col-12 col-lg-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-rosa px-4">
                        <i class="fa-solid fa-filter me-1"></i> Filtrar
                    </button>
                    @if($filtrosActivos > 0)
                        <a href="{{ route('productos.index', ['vista' => $vista]) }}" class="btn btn-outline-secondary" style="border-radius:10px">
                            <i class="fa-solid fa-xmark me-1"></i> Quitar filtros ({{ $filtrosActivos }})
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- VISTA + CONTADOR --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="selector-vista">
                <a href="{{ $urlCon(['vista' => 'producto', 'orden' => null]) }}" class="{{ $vista === 'producto' ? 'activa' : '' }}">
                    <i class="fa-solid fa-box me-1"></i> Por producto
                </a>
                <a href="{{ $urlCon(['vista' => 'viaje', 'orden' => null]) }}" class="{{ $vista === 'viaje' ? 'activa' : '' }}">
                    <i class="fa-solid fa-plane-departure me-1"></i> Por viaje
                </a>
            </div>

            <small class="text-muted">
                @if($vista === 'producto')
                    {{ $filas->total() }} producto(s) · cada uno suma todos sus viajes
                @else
                    {{ $filas->total() }} compra(s) · un renglón por producto en cada viaje
                @endif
            </small>
        </div>

        {{-- TABLA --}}
        <div class="table-responsive">

            @if($vista === 'producto')
                <table class="tabla-productos" x-data="{ abierto: null }">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th class="num">Viajes</th>
                            <th class="num">Comprados</th>
                            <th class="num">Vendidos</th>
                            <th class="num">Existencia</th>
                            <th class="num">Último costo</th>
                            <th class="num">Precio sugerido</th>
                            <th class="num">Valor a costo</th>
                            <th>Última compra</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($filas as $fila)
                            <tr class="fila-principal">
                                <td>
                                    <div class="producto-nombre">{{ $fila->producto->nombre }}</div>
                                    <div class="producto-marca">{{ $fila->producto->marca ?: 'Sin marca' }}</div>
                                </td>
                                <td>
                                    @if($fila->producto->categoria)
                                        <span class="badge-categoria">{{ $fila->producto->categoria->nombre }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="num">
                                    <button type="button" class="btn-lotes"
                                            :class="{ 'abierto': abierto === {{ $fila->producto->id }} }"
                                            @click="abierto = abierto === {{ $fila->producto->id }} ? null : {{ $fila->producto->id }}"
                                            title="Ver de qué viajes viene">
                                        {{ $fila->viajes }}
                                        <i class="fa-solid fa-chevron-down ms-1" style="font-size:10px"></i>
                                    </button>
                                </td>
                                <td class="num">{{ $fila->comprados }}</td>
                                <td class="num">{{ $fila->vendidos }}</td>
                                <td class="num">
                                    <span class="badge-existencia {{ $estadoExistencia($fila->existencia) }}">{{ $fila->existencia }}</span>
                                </td>
                                <td class="num">{{ $L($fila->ultimo_costo) }}</td>
                                <td class="num text-success fw-semibold">{{ $L($fila->ultimo_precio) }}</td>
                                <td class="num">{{ $L($fila->valor_costo) }}</td>
                                <td class="text-nowrap">{{ $fila->ultima_compra->format('d/m/Y') }}</td>
                            </tr>

                            {{-- De qué viajes viene --}}
                            <tr class="fila-lotes" x-show="abierto === {{ $fila->producto->id }}" x-cloak>
                                <td colspan="10">
                                    <table class="tabla-lotes">
                                        <thead>
                                            <tr>
                                                <th>Viaje</th>
                                                <th>Fecha</th>
                                                <th class="text-end">Comprados</th>
                                                <th class="text-end">Vendidos</th>
                                                <th class="text-end">Existencia</th>
                                                <th class="text-end">Precio $</th>
                                                <th class="text-end">Costo c/u</th>
                                                <th class="text-end">Sugerido</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($fila->lotes as $lote)
                                                <tr>
                                                    <td>
                                                        <a class="link-viaje" href="{{ route('compras.show', $lote->compra) }}">
                                                            {{ $lote->compra->nombre }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $lote->compra->fecha->format('d/m/Y') }}</td>
                                                    <td class="text-end">{{ $lote->cantidad }}</td>
                                                    <td class="text-end">{{ $lote->vendidos }}</td>
                                                    <td class="text-end">
                                                        <span class="badge-existencia {{ $estadoExistencia((int) $lote->existencia) }}">{{ $lote->existencia }}</span>
                                                    </td>
                                                    <td class="text-end">$ {{ number_format($lote->precio_compra_usd, 2) }}</td>
                                                    <td class="text-end">{{ $L($lote->costo_unitario) }}</td>
                                                    <td class="text-end text-success">{{ $L($lote->precio_venta) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    @include('productos._vacio')
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="tabla-productos">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Viaje</th>
                            <th class="num">Comprados</th>
                            <th class="num">Vendidos</th>
                            <th class="num">Existencia</th>
                            <th class="num">Precio $</th>
                            <th class="num">Costo c/u</th>
                            <th class="num">Precio sugerido</th>
                            <th class="num">Valor a costo</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($filas as $fila)
                            <tr class="fila-principal">
                                <td>
                                    <div class="producto-nombre">{{ $fila->producto->nombre }}</div>
                                    <div class="producto-marca">{{ $fila->producto->marca ?: 'Sin marca' }}</div>
                                </td>
                                <td>
                                    @if($fila->producto->categoria)
                                        <span class="badge-categoria">{{ $fila->producto->categoria->nombre }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <a class="link-viaje" href="{{ route('compras.show', $fila->compra) }}">{{ $fila->compra->nombre }}</a>
                                    <div class="producto-marca">{{ $fila->compra->fecha->format('d/m/Y') }}</div>
                                </td>
                                <td class="num">{{ $fila->comprados }}</td>
                                <td class="num">{{ $fila->vendidos }}</td>
                                <td class="num">
                                    <span class="badge-existencia {{ $estadoExistencia($fila->existencia) }}">{{ $fila->existencia }}</span>
                                </td>
                                <td class="num">$ {{ number_format($fila->detalle->precio_compra_usd, 2) }}</td>
                                <td class="num">{{ $L($fila->detalle->costo_unitario) }}</td>
                                <td class="num text-success fw-semibold">{{ $L($fila->detalle->precio_venta) }}</td>
                                <td class="num">{{ $L($fila->valor_costo) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    @include('productos._vacio')
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        @if($filas->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $filas->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    // Los selectores y fechas filtran al cambiar; la búsqueda, con Enter o el botón.
    // Los filtros vacíos no se envían, para que la dirección quede limpia.
    const formFiltros = document.getElementById('formFiltros');

    function enviarFiltros() {
        formFiltros.querySelectorAll('input, select').forEach(function (campo) {
            campo.disabled = campo.value === '';
        });
        formFiltros.submit();
    }

    formFiltros.addEventListener('submit', function (evento) {
        evento.preventDefault();
        enviarFiltros();
    });

    formFiltros.querySelectorAll('.auto-filtrar').forEach(function (campo) {
        campo.addEventListener('change', enviarFiltros);
    });
</script>

@endsection
