@extends('layouts.app')

@section('title', 'Detalle del viaje')

@section('content')

<style>
    .detalle-hero {
        background: linear-gradient(135deg, #eef6ff, #ffffff);
        border: 0;
        border-radius: 20px;
    }

    .detalle-icono {
        width: 58px;
        height: 58px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #dbeafe;
        color: #0d6efd;
        font-size: 1.45rem;
        flex-shrink: 0;
    }

    .detalle-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
    }

    .chip-parametro {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 50px;
        padding: 5px 12px;
        font-size: .85rem;
        white-space: nowrap;
    }

    .chip-parametro small {
        color: #6c757d;
    }

    .resumen-financiero {
        border-radius: 14px;
        padding: 14px 16px;
        height: 100%;
    }

    .resumen-financiero small {
        display: block;
        color: #6c757d;
    }

    .pestanas-viaje {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding: 12px 16px 0;
        border-bottom: 1px solid #e9ecef;
        scrollbar-width: thin;
    }

    .pestana {
        border: 0;
        background: transparent;
        color: #6c757d;
        padding: 10px 14px;
        border-radius: 10px 10px 0 0;
        font-weight: 600;
        white-space: nowrap;
        border-bottom: 3px solid transparent;
    }

    .pestana:hover {
        color: #0d6efd;
        background: #f8fbff;
    }

    .pestana.activa {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
        background: #f0f7ff;
    }

    .pestana .badge {
        font-weight: 600;
    }

    .tabla-detalles thead th {
        background: #f8f9fa;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-size: .74rem;
        white-space: nowrap;
        border-bottom: 0;
    }

    .tabla-detalles tbody tr.fila-producto:hover {
        background-color: #f8fbff;
    }

    .tabla-detalles tfoot td {
        background: #fff8e6;
        font-weight: 700;
        border-top: 2px solid #ffe69c;
    }

    .fila-extra td {
        background: #fbfcfe;
    }

    .cadena-calculo {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        font-size: .85rem;
    }

    .paso {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 6px 10px;
        line-height: 1.2;
    }

    .paso small {
        display: block;
        color: #6c757d;
        font-size: .72rem;
    }

    .paso.final {
        border-color: #a3cfbb;
        background: #f0fdf4;
    }

    .estado-viaje {
        border-radius: 50px;
        padding: 6px 10px;
        font-size: .76rem;
        font-weight: 600;
    }

    .estado-abierta {
        background: #d1e7dd;
        color: #146c43;
    }

    .estado-cerrada {
        background: #e2e3e5;
        color: #41464b;
    }

    .badge-categoria {
        background: #f3e8ff;
        color: #6f42c1;
        font-weight: 600;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .detalle-hero {
        background: linear-gradient(135deg, #212a34, #211f24);
    }

    [data-bs-theme="dark"] .detalle-icono {
        background: #212934;
        color: #79a8ec;
    }

    [data-bs-theme="dark"] .chip-parametro {
        background: #211f24;
        border: 1px solid #383b3f;
    }

    [data-bs-theme="dark"] .chip-parametro small {
        color: #abb1b6;
    }

    [data-bs-theme="dark"] .resumen-financiero small {
        color: #abb1b6;
    }

    [data-bs-theme="dark"] .pestanas-viaje {
        border-bottom: 1px solid #383b3f;
    }

    [data-bs-theme="dark"] .pestana {
        color: #abb1b6;
    }

    [data-bs-theme="dark"] .pestana:hover {
        color: #79a8ec;
        background: #212934;
    }

    [data-bs-theme="dark"] .pestana.activa {
        color: #79a8ec;
        background: #212934;
    }

    [data-bs-theme="dark"] .tabla-detalles thead th {
        background: #16181a;
        color: #abb1b6;
    }

    [data-bs-theme="dark"] .tabla-detalles tbody tr.fila-producto:hover {
        background-color: #212934;
    }

    [data-bs-theme="dark"] .tabla-detalles tfoot td {
        background: #342e21;
        border-top: 2px solid #4f4a39;
    }

    [data-bs-theme="dark"] .fila-extra td {
        background: #16181c;
    }

    [data-bs-theme="dark"] .paso {
        background: #211f24;
        border: 1px solid #383b3f;
    }

    [data-bs-theme="dark"] .paso small {
        color: #abb1b6;
    }

    [data-bs-theme="dark"] .paso.final {
        background: #213426;
    }

    [data-bs-theme="dark"] .estado-abierta {
        background: #34463e;
        color: #7ee7b6;
    }

    [data-bs-theme="dark"] .estado-cerrada {
        background: #3d3e40;
        color: #cdd0d4;
    }

    [data-bs-theme="dark"] .badge-categoria {
        background: #2a2134;
        color: #a78cd9;
    }
</style>

@php
    $L = fn ($valor) => 'L. ' . number_format((float) $valor, 2);
    $USD = fn ($valor) => '$ ' . number_format((float) $valor, 2);
    $abierta = $compra->estado === 'abierta';

    $pestanaInicial = $pestanas->has(request('pestana')) ? request('pestana') : 'todas';

    $claveDe = fn ($detalle) => $detalle->producto?->categoria_id
        ? 'c' . $detalle->producto->categoria_id
        : 'sin';
@endphp

<div class="container-fluid container-xl my-4"
     x-data="{
        tab: @js($pestanaInicial),
        abierto: null,
        modo: null,
        resumenes: @js($pestanas->map(fn ($p) => $p['resumen'])),
        get r() { return this.resumenes[this.tab]; },
        verPestana(clave) {
            this.tab = clave;
            this.abierto = null;
            const url = new URL(window.location);
            url.searchParams.set('pestana', clave);
            window.history.replaceState({}, '', url);
        },
        alternar(id, modo) {
            if (this.abierto === id && this.modo === modo) {
                this.abierto = null;
            } else {
                this.abierto = id;
                this.modo = modo;
            }
        },
        L(v) { return 'L. ' + Number(v).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
        USD(v) { return '$ ' + Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
     }">

    {{-- Encabezado --}}
    <div class="card detalle-hero shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                <div class="d-flex align-items-center">
                    <span class="detalle-icono me-3">
                        <i class="fa-solid fa-plane-departure"></i>
                    </span>

                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h2 class="mb-0">{{ $compra->nombre }}</h2>

                            <span class="estado-viaje {{ $abierta ? 'estado-abierta' : 'estado-cerrada' }}">
                                <i class="fa-solid {{ $abierta ? 'fa-lock-open' : 'fa-lock' }} me-1"></i>
                                {{ ucfirst($compra->estado) }}
                            </span>
                        </div>

                        <p class="text-muted mb-0 mt-1">
                            <i class="fa-solid fa-calendar-days me-1"></i>
                            {{ $compra->fecha->format('d/m/Y') }}
                            @if($compra->ciudad)
                                · <i class="fa-solid fa-location-dot ms-1 me-1"></i>
                                {{ $compra->ciudad }}, {{ $compra->pais }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-start justify-content-lg-end gap-2">
                    <a href="{{ route('compras.index') }}" class="btn btn-outline-secondary" title="Volver">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    @if($abierta)
                        <a href="{{ route('compras.edit', $compra) }}" class="btn btn-outline-primary">
                            <i class="fa-solid fa-pen me-1"></i>
                            Editar viaje
                        </a>
                    @endif

                    <form action="{{ route('compras.estado', $compra) }}" method="POST"
                          onsubmit="return confirm(@js($abierta
                              ? '¿Cerrar el viaje? Sus valores quedarán fijos hasta que lo reabras.'
                              : '¿Reabrir el viaje para hacer correcciones?'))">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-secondary">
                            <i class="fa-solid {{ $abierta ? 'fa-lock' : 'fa-lock-open' }} me-1"></i>
                            {{ $abierta ? 'Cerrar viaje' : 'Reabrir viaje' }}
                        </button>
                    </form>

                    @if($abierta)
                        <a :href="@js(route('compras.detalles.create', $compra)) + (resumenes[tab] && tab.startsWith('c') ? '?categoria=' + tab.substring(1) : '')"
                           href="{{ route('compras.detalles.create', $compra) }}"
                           class="btn btn-success">
                            <i class="fa-solid fa-plus me-1"></i>
                            Agregar productos
                        </a>
                    @endif
                </div>
            </div>

            {{-- Parámetros del viaje --}}
            <div class="d-flex flex-wrap gap-2 mt-3">
                <span class="chip-parametro">
                    <i class="fa-solid fa-dollar-sign text-success"></i>
                    <small>Dólar</small> <strong>L. {{ rtrim(rtrim(number_format($compra->tipo_cambio, 4), '0'), '.') }}</strong>
                </span>
                <span class="chip-parametro">
                    <i class="fa-solid fa-receipt text-primary"></i>
                    <small>Impuesto USA</small> <strong>{{ (float) $compra->porcentaje_isv_usa }}%</strong>
                </span>
                <span class="chip-parametro">
                    <i class="fa-solid fa-suitcase-rolling text-warning"></i>
                    <small>Gastos</small> <strong>{{ (float) $compra->porcentaje_gasto }}%</strong>
                </span>
                <span class="chip-parametro">
                    <i class="fa-solid fa-chart-line text-info"></i>
                    <small>Margen</small> <strong>× {{ (float) $compra->multiplicador_venta }}</strong>
                </span>
                @if($abierta)
                    <a href="{{ route('compras.edit', $compra) }}" class="chip-parametro text-decoration-none">
                        <i class="fa-solid fa-rotate"></i>
                        <small>Cambiar y recalcular</small>
                    </a>
                @endif
            </div>

            @if($compra->observaciones)
                <div class="small text-muted mt-3">
                    <i class="fa-solid fa-note-sticky text-warning me-1"></i>
                    {{ $compra->observaciones }}
                </div>
            @endif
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

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Resumen de la pestaña activa --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="resumen-financiero bg-primary-subtle">
                <small>Productos / unidades</small>
                <strong class="fs-5 text-primary" x-text="r.productos + ' / ' + r.unidades"></strong>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="resumen-financiero bg-light border">
                <small>Invertido en USA</small>
                <strong class="fs-5" x-text="USD(r.neto_usd)"></strong>
                <small x-text="'Sin impuesto: ' + USD(r.compra_usd)"></small>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="resumen-financiero bg-warning-subtle">
                <small>Costo total (con gastos)</small>
                <strong class="fs-5 text-dark" x-text="L(r.costo)"></strong>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="resumen-financiero bg-success-subtle">
                <small>Venta esperada</small>
                <strong class="fs-5 text-success" x-text="L(r.venta)"></strong>
                <small x-text="'Utilidad: ' + L(r.utilidad)"></small>
            </div>
        </div>
        <div class="col-12 col-lg">
            <div class="resumen-financiero bg-info-subtle">
                <small>Vendido / en existencia</small>
                <strong class="fs-5 text-info" x-text="r.vendidos + ' / ' + r.existencia"></strong>
            </div>
        </div>
    </div>

    {{-- Productos por categoría --}}
    <div class="card detalle-card shadow-sm">

        <div class="pestanas-viaje">
            @foreach($pestanas as $clave => $pestana)
                <button type="button"
                        class="pestana"
                        :class="{ 'activa': tab === @js($clave) }"
                        @click="verPestana(@js($clave))">
                    <i class="fa-solid {{ $pestana['icono'] }} me-1"></i>
                    {{ $pestana['nombre'] }}
                    <span class="badge rounded-pill {{ $pestana['resumen']['productos'] ? 'bg-primary' : 'bg-secondary-subtle text-secondary' }} ms-1">
                        {{ $pestana['resumen']['productos'] }}
                    </span>
                </button>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="table tabla-detalles align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Producto</th>
                        <th class="text-center">Cant.</th>
                        <th class="text-end">Precio $</th>
                        <th class="text-end">Costo c/u</th>
                        <th class="text-end">Venta sugerida</th>
                        <th class="text-end d-none d-md-table-cell">Utilidad c/u</th>
                        <th class="text-end d-none d-lg-table-cell">Costo total</th>
                        <th class="text-center">Vendido / Exist.</th>
                        <th class="text-end pe-4"></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($compra->detalles as $detalle)
                        @php $clave = $claveDe($detalle); @endphp

                        <tr class="fila-producto"
                            x-show="tab === 'todas' || tab === @js($clave)">
                            <td class="ps-4">
                                <div class="fw-semibold">
                                    {{ $detalle->producto->nombre ?? 'Sin producto' }}
                                </div>
                                <small class="text-muted">
                                    {{ $detalle->producto->marca ?: 'Sin marca' }}
                                </small>
                                <span class="badge badge-categoria ms-1" x-show="tab === 'todas'">
                                    {{ $detalle->producto?->categoria?->nombre ?? 'Sin categoría' }}
                                </span>
                            </td>

                            <td class="text-center fw-semibold">{{ $detalle->cantidad }}</td>

                            <td class="text-end">{{ $USD($detalle->precio_compra_usd) }}</td>

                            <td class="text-end fw-semibold">{{ $L($detalle->costo_unitario) }}</td>

                            <td class="text-end fw-semibold text-success">{{ $L($detalle->precio_venta) }}</td>

                            <td class="text-end text-info d-none d-md-table-cell">{{ $L($detalle->utilidad) }}</td>

                            <td class="text-end d-none d-lg-table-cell">{{ $L($detalle->costo_global) }}</td>

                            <td class="text-center">
                                <span class="badge bg-light text-dark border">
                                    {{ $detalle->vendidos }} / {{ $detalle->existencia }}
                                </span>
                            </td>

                            <td class="text-end pe-4 text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        title="Ver cálculo"
                                        :class="{ 'active': abierto === {{ $detalle->id }} && modo === 'calculo' }"
                                        @click="alternar({{ $detalle->id }}, 'calculo')">
                                    <i class="fa-solid fa-calculator"></i>
                                </button>

                                @if($abierta)
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            title="Corregir"
                                            :class="{ 'active': abierto === {{ $detalle->id }} && modo === 'editar' }"
                                            @click="alternar({{ $detalle->id }}, 'editar')">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    @if($detalle->vendidos == 0)
                                        <form action="{{ route('compras.detalles.destroy', [$compra, $detalle]) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este producto del viaje?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>

                        {{-- Desglose del cálculo / corrección --}}
                        <tr class="fila-extra"
                            x-show="abierto === {{ $detalle->id }} && (tab === 'todas' || tab === @js($clave))"
                            x-cloak>
                            <td colspan="9" class="px-4 py-3">

                                <div x-show="modo === 'calculo'" class="cadena-calculo">
                                    <span class="paso"><small>Precio</small>{{ $USD($detalle->precio_compra_usd) }}</span>
                                    <i class="fa-solid fa-plus text-muted"></i>
                                    <span class="paso"><small>Impuesto USA {{ (float) $compra->porcentaje_isv_usa }}%</small>$ {{ number_format($detalle->isv_usa, 2) }}</span>
                                    <i class="fa-solid fa-equals text-muted"></i>
                                    <span class="paso"><small>Valor neto</small>$ {{ number_format($detalle->valor_neto_usd, 2) }}</span>
                                    <i class="fa-solid fa-xmark text-muted"></i>
                                    <span class="paso"><small>Dólar</small>{{ (float) $compra->tipo_cambio }}</span>
                                    <i class="fa-solid fa-equals text-muted"></i>
                                    <span class="paso"><small>En lempiras</small>{{ $L($detalle->precio_compra_l) }}</span>
                                    <i class="fa-solid fa-plus text-muted"></i>
                                    <span class="paso"><small>Gastos {{ (float) $compra->porcentaje_gasto }}%</small>{{ $L($detalle->gastos_asignados) }}</span>
                                    <i class="fa-solid fa-equals text-muted"></i>
                                    <span class="paso"><small>Costo c/u</small><strong>{{ $L($detalle->costo_unitario) }}</strong></span>
                                    <i class="fa-solid fa-xmark text-muted"></i>
                                    <span class="paso"><small>Margen</small>{{ (float) $compra->multiplicador_venta }}</span>
                                    <i class="fa-solid fa-equals text-muted"></i>
                                    <span class="paso final"><small>Venta sugerida</small><strong class="text-success">{{ $L($detalle->precio_venta) }}</strong></span>
                                    <span class="ms-lg-3 text-muted">
                                        Utilidad total: <strong class="text-info">{{ $L($detalle->utilidad_total) }}</strong>
                                    </span>
                                </div>

                                @if($abierta)
                                    <form x-show="modo === 'editar'"
                                          action="{{ route('compras.detalles.update', [$compra, $detalle]) }}"
                                          method="POST"
                                          class="row g-2 align-items-end">
                                        @csrf
                                        @method('PUT')

                                        <div class="col-12 col-md-4">
                                            <label class="form-label small fw-semibold mb-1">Categoría</label>
                                            <select name="categoria_id" class="form-select form-select-sm">
                                                <option value="">Sin categoría</option>
                                                @foreach($categorias as $categoria)
                                                    <option value="{{ $categoria->id }}"
                                                        @selected($detalle->producto?->categoria_id === $categoria->id)>
                                                        {{ $categoria->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-6 col-md-2">
                                            <label class="form-label small fw-semibold mb-1">Cantidad</label>
                                            <input type="number" name="cantidad" class="form-control form-control-sm"
                                                   min="{{ max(1, $detalle->vendidos) }}" step="1"
                                                   value="{{ $detalle->cantidad }}" required>
                                        </div>

                                        <div class="col-6 col-md-2">
                                            <label class="form-label small fw-semibold mb-1">Precio $</label>
                                            <input type="number" name="precio_compra_usd" class="form-control form-control-sm"
                                                   min="0.01" step="0.01"
                                                   value="{{ $detalle->precio_compra_usd }}" required>
                                        </div>

                                        <div class="col-12 col-md-4 d-flex gap-2">
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="fa-solid fa-check me-1"></i>
                                                Guardar y recalcular
                                            </button>
                                            <button type="button" class="btn btn-sm btn-light" @click="abierto = null">
                                                Cancelar
                                            </button>
                                        </div>

                                        @if($detalle->vendidos > 0)
                                            <div class="col-12">
                                                <small class="text-muted">
                                                    Ya se vendieron {{ $detalle->vendidos }}; la cantidad no puede ser menor.
                                                </small>
                                            </div>
                                        @endif
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                    {{-- Pestaña vacía --}}
                    @foreach($pestanas as $clave => $pestana)
                        @if($pestana['resumen']['productos'] === 0)
                            <tr x-show="tab === @js($clave)" x-cloak>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fa-solid fa-box-open text-muted fs-1 mb-3"></i>
                                    <h5>
                                        {{ $clave === 'todas' ? 'Este viaje aún no tiene productos' : 'No hay productos de ' . $pestana['nombre'] }}
                                    </h5>

                                    @if($abierta)
                                        <a href="{{ route('compras.detalles.create', [$compra] + ($pestana['categoria_id'] ? ['categoria' => $pestana['categoria_id']] : [])) }}"
                                           class="btn btn-success mt-2">
                                            <i class="fa-solid fa-plus me-1"></i>
                                            Agregar productos
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>

                {{-- Totales de la pestaña (fila TOTALES del Excel) --}}
                <tfoot x-show="r.productos > 0">
                    <tr>
                        <td class="ps-4">Totales</td>
                        <td class="text-center" x-text="r.unidades"></td>
                        <td class="text-end" x-text="USD(r.compra_usd)"></td>
                        <td></td>
                        <td class="text-end text-success" x-text="L(r.venta)"></td>
                        <td class="text-end text-info d-none d-md-table-cell" x-text="L(r.utilidad)"></td>
                        <td class="text-end d-none d-lg-table-cell" x-text="L(r.costo)"></td>
                        <td class="text-center" x-text="r.vendidos + ' / ' + r.existencia"></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <p class="small text-muted mt-3 mb-0">
        <i class="fa-solid fa-circle-info me-1"></i>
        En la fila de totales, "Venta sugerida" y "Utilidad" son el total esperado si se vende todo al precio sugerido.
    </p>
</div>

@endsection
