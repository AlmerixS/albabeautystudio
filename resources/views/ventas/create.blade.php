@extends('layouts.app')

@section('title', 'Nueva venta')

@section('content')

<style>
    .venta-container {
        padding: 30px;
        background: #f8f9fa;
        min-height: 100vh;
    }

    .venta-header {
        background: linear-gradient(135deg, #ffffff, #fdf5f8);
        border-radius: 20px;
        padding: 24px 28px;
        margin-bottom: 22px;
        border: 1px solid #f1dce3;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .venta-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #333;
    }

    .numero-venta {
        background: #f4e9ed;
        color: #9d536e;
        border-radius: 10px;
        padding: 6px 12px;
        font-weight: 700;
        font-size: 15px;
    }

    .tarjeta {
        background: white;
        border-radius: 18px;
        padding: 22px;
        border: 1px solid #eee;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
        margin-bottom: 20px;
    }

    .tarjeta-titulo {
        font-size: 13px;
        font-weight: 700;
        color: #9d536e;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 14px;
    }

    .tarjeta .form-control,
    .tarjeta .form-select {
        border-radius: 10px;
    }

    .tarjeta .form-control:focus,
    .tarjeta .form-select:focus {
        border-color: #d96b91;
        box-shadow: 0 0 0 3px rgba(217, 107, 145, 0.12);
    }

    .tarjeta label {
        font-size: 13px;
        font-weight: 600;
        color: #666;
        margin-bottom: 4px;
    }

    /* Buscador de productos */
    .buscador {
        position: relative;
    }

    .resultados {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 30;
        background: white;
        border: 1px solid #f0dce3;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .1);
        max-height: 330px;
        overflow-y: auto;
    }

    .resultado {
        padding: 10px 14px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #f7eef1;
    }

    .resultado:last-child {
        border-bottom: 0;
    }

    .resultado.activo,
    .resultado:hover {
        background: #fdf5f8;
    }

    .resultado small {
        color: #999;
    }

    /* Líneas */
    .tabla-lineas {
        width: 100%;
    }

    .tabla-lineas th {
        font-size: 12px;
        color: #999;
        font-weight: 700;
        text-transform: uppercase;
        padding: 8px 6px;
        border-bottom: 1px solid #f0dce3;
        white-space: nowrap;
    }

    .tabla-lineas td {
        padding: 12px 6px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: top;
    }

    .cantidad-control {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .cantidad-control button {
        width: 30px;
        height: 34px;
        border: 1px solid #eadde2;
        background: #fdf5f8;
        border-radius: 8px;
        color: #9d536e;
        font-weight: 700;
    }

    .cantidad-control input {
        width: 60px;
        text-align: center;
    }

    .aviso-linea {
        font-size: 12px;
        margin-top: 4px;
    }

    .cantidad-control button {
        touch-action: manipulation;
        -webkit-user-select: none;
        user-select: none;
        transition: transform .14s var(--alba-ease-out), background-color .15s ease;
    }

    .cantidad-control button:active {
        transform: scale(.9);
        background: #f6e3ea;
    }

    /*
     * En el celular cada línea es una tarjeta: producto y botón de quitar
     * arriba, cantidad y precio en medio, subtotal abajo. Así no hay que
     * desplazar la tabla de lado.
     */
    @media (max-width: 575.98px) {
        .tabla-lineas thead {
            display: none;
        }

        .tabla-lineas,
        .tabla-lineas tbody {
            display: block;
        }

        .tabla-lineas tr {
            display: grid;
            grid-template-columns: 1fr auto;
            grid-template-areas:
                "producto quitar"
                "cantidad precio"
                "subtotal subtotal";
            column-gap: 12px;
            row-gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid #f3e6eb;
        }

        .tabla-lineas td {
            display: block;
            padding: 0;
            border: 0;
        }

        .tabla-lineas td:nth-child(1) { grid-area: producto; }
        .tabla-lineas td:nth-child(2) { grid-area: cantidad; }
        .tabla-lineas td:nth-child(3) { grid-area: precio; max-width: 150px; }
        .tabla-lineas td:nth-child(4) { grid-area: subtotal; }
        .tabla-lineas td:nth-child(5) { grid-area: quitar; }

        .tabla-lineas td:nth-child(2)::before,
        .tabla-lineas td:nth-child(3)::before,
        .tabla-lineas td:nth-child(4)::before {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #a0a5ab;
            margin-bottom: 4px;
            text-align: left;
        }

        .tabla-lineas td:nth-child(2)::before { content: "Cantidad"; }
        .tabla-lineas td:nth-child(3)::before { content: "Precio unitario"; }

        .tabla-lineas td:nth-child(4) {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding-top: 8px;
            border-top: 1px dashed #f0dce3;
        }

        .tabla-lineas td:nth-child(4)::before {
            content: "Subtotal";
            margin: 0;
        }

        .tabla-lineas + .vacio-lineas,
        .table-responsive:has(.tabla-lineas) {
            overflow: visible;
        }

        .cantidad-control button {
            width: 36px;
            height: 38px;
        }
    }

    .vacio-lineas {
        text-align: center;
        color: #aaa;
        padding: 40px 10px;
    }

    /* Resumen */
    .resumen-sticky {
        position: sticky;
        top: 20px;
    }

    .fila-total {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 15px;
    }

    .fila-total.grande {
        border-top: 2px solid #f0dce3;
        margin-top: 8px;
        padding-top: 12px;
        font-size: 24px;
        font-weight: 800;
        color: #c4577d;
    }

    .formas-pago {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
    }

    .formas-pago label,
    .tipo-referencia label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        border: 1px solid #eadde2;
        border-radius: 10px;
        padding: 11px 8px;
        cursor: pointer;
        font-size: 14px;
        margin: 0;
        color: #666;
        transition: all .15s ease;
    }

    .formas-pago label:hover,
    .tipo-referencia label:hover {
        border-color: #d96b91;
    }

    .tipo-referencia {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
        margin-bottom: 10px;
    }

    .tipo-referencia label {
        padding: 7px 8px;
        font-size: 13px;
    }

    .tipo-referencia input {
        display: none;
    }

    .tipo-referencia input:checked + label {
        background: #fdf5f8;
        border-color: #d96b91;
        color: #c4577d;
        font-weight: 700;
    }

    .zona-foto {
        display: block;
        border: 2px dashed #eadde2;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        color: #999;
        cursor: pointer;
        font-size: 13px;
        margin: 0;
    }

    .zona-foto:hover {
        border-color: #d96b91;
        color: #c4577d;
    }

    .vista-foto {
        position: relative;
    }

    .vista-foto img {
        width: 100%;
        max-height: 220px;
        object-fit: contain;
        border-radius: 10px;
        border: 1px solid #eee;
        background: #fafafa;
    }

    .formas-pago input {
        display: none;
    }

    .formas-pago input:checked + label {
        background: #fdf5f8;
        border-color: #d96b91;
        color: #c4577d;
        font-weight: 700;
    }

    .interno {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13.5px;
    }

    .btn-guardar {
        background: #d96b91;
        border: none;
        color: white;
        width: 100%;
        border-radius: 12px;
        padding: 14px;
        font-size: 16px;
        font-weight: 700;
    }

    .btn-guardar:hover:not(:disabled) {
        background: #c4577d;
    }

    .btn-guardar:disabled {
        opacity: .5;
    }

    @media (max-width: 768px) {
        .venta-container {
            padding: 14px;
        }
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .venta-container {
        background: #16181a;
    }

    [data-bs-theme="dark"] .venta-header {
        background: linear-gradient(135deg, #211f24, #342128);
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .venta-header h1 {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .numero-venta {
        background: #302428;
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .tarjeta {
        background: #211f24;
        border: 1px solid #3b3b3b;
    }

    [data-bs-theme="dark"] .tarjeta-titulo {
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .tarjeta label {
        color: #b4b4b4;
    }

    [data-bs-theme="dark"] .resultados {
        background: #211f24;
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .resultado {
        border-bottom: 1px solid #423137;
    }

    [data-bs-theme="dark"] .resultado.activo,
    [data-bs-theme="dark"] .resultado:hover {
        background: #342128;
    }

    [data-bs-theme="dark"] .resultado small {
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .tabla-lineas th {
        color: #a8a8a8;
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .tabla-lineas td {
        border-bottom: 1px solid #393939;
    }

    [data-bs-theme="dark"] .cantidad-control button {
        border: 1px solid #44383c;
        background: #342128;
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .cantidad-control button:active {
        background: #342128;
    }

    @media (max-width: 575.98px) {
        [data-bs-theme="dark"] .tabla-lineas tr {
            border-bottom: 1px solid #433339;
        }

        [data-bs-theme="dark"] .tabla-lineas td:nth-child(2)::before,
        [data-bs-theme="dark"] .tabla-lineas td:nth-child(3)::before,
        [data-bs-theme="dark"] .tabla-lineas td:nth-child(4)::before {
            color: #9fa4aa;
        }

        [data-bs-theme="dark"] .tabla-lineas td:nth-child(4) {
            border-top: 1px dashed #47333a;
        }
    }

    [data-bs-theme="dark"] .vacio-lineas {
        color: #a3a3a3;
    }

    [data-bs-theme="dark"] .fila-total.grande {
        border-top: 2px solid #47333a;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .formas-pago label,
    [data-bs-theme="dark"] .tipo-referencia label {
        border: 1px solid #44383c;
        color: #b4b4b4;
    }

    [data-bs-theme="dark"] .tipo-referencia input:checked + label {
        background: #342128;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .zona-foto {
        border: 2px dashed #44383c;
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .zona-foto:hover {
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .vista-foto img {
        border: 1px solid #3b3b3b;
        background: #181818;
    }

    [data-bs-theme="dark"] .formas-pago input:checked + label {
        background: #342128;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .interno {
        background: #16181a;
    }
</style>

<div class="venta-container"
     x-data="formularioVenta({
        productos: @js($productos),
        lineasPrevias: @js(old('lineas', [])),
        descuento: @js(old('descuento', '')),
        formaPago: @js(old('forma_pago', 'Efectivo')),
        montoRecibido: @js(old('monto_recibido', '')),
        clienteId: @js((string) old('cliente_id', '')),
        tipoReferencia: @js(old('tipo_referencia', 'numero')),
     })">

    <div class="venta-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>🛍️ Nueva venta</h1>
            <p class="text-muted mb-0">Registro interno de la venta: descuenta el inventario y calcula la utilidad.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            @foreach ($errors->all() as $error)
                <div><i class="fa-solid fa-circle-exclamation me-1"></i> {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('ventas.store') }}" method="POST" enctype="multipart/form-data"
          x-ref="formulario" @submit.prevent="confirmar()">
        @csrf

        <div class="row g-4">

            {{-- IZQUIERDA --}}
            <div class="col-12 col-xl-8">

                {{-- Cliente y fecha --}}
                <div class="tarjeta">
                    <div class="tarjeta-titulo"><i class="fa-solid fa-user me-1"></i> Cliente y fecha</div>

                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label for="cliente_id">Cliente registrado</label>
                            <select id="cliente_id" name="cliente_id" class="form-select" x-model="clienteId">
                                <option value="">— No registrado —</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}">
                                        {{ $cliente->nombre }} {{ $cliente->apellido }}
                                        @if($cliente->telefono) · {{ (int) $cliente->telefono }} @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-4" x-show="clienteId === ''">
                            <label for="cliente_nombre">Nombre del cliente</label>
                            <input type="text" id="cliente_nombre" name="cliente_nombre" class="form-control"
                                   maxlength="150" placeholder="Consumidor final"
                                   value="{{ old('cliente_nombre') }}">
                        </div>

                        <div class="col-12 col-md-3">
                            <label for="fecha">Fecha y hora</label>
                            <input type="datetime-local" id="fecha" name="fecha" class="form-control"
                                   value="{{ old('fecha', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>
                </div>

                {{-- Productos --}}
                <div class="tarjeta">
                    <div class="tarjeta-titulo"><i class="fa-solid fa-box me-1"></i> Productos</div>

                    <div class="buscador mb-3" @click.outside="abiertoBuscador = false">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" class="form-control" x-ref="buscador"
                                   placeholder="Escribe el nombre o la marca del producto..."
                                   x-model="busqueda"
                                   @focus="abiertoBuscador = true"
                                   @input="abiertoBuscador = true; seleccionado = 0"
                                   @keydown.arrow-down.prevent="moverSeleccion(1)"
                                   @keydown.arrow-up.prevent="moverSeleccion(-1)"
                                   @keydown.enter.prevent="agregarSeleccionado()"
                                   @keydown.escape="abiertoBuscador = false"
                                   autocomplete="off">
                        </div>

                        <div class="resultados" x-show="abiertoBuscador && busqueda.trim().length > 0" x-cloak
                             x-transition.origin.top.duration.180ms>
                            <template x-for="(p, i) in resultados" :key="p.id">
                                <div class="resultado" :class="{ 'activo': i === seleccionado }"
                                     @mouseenter="seleccionado = i" @click="agregar(p)">
                                    <div>
                                        <div class="fw-semibold" x-text="p.nombre"></div>
                                        <small x-text="[p.marca, p.categoria].filter(Boolean).join(' · ') || 'Sin marca'"></small>
                                    </div>
                                    <div class="text-end text-nowrap">
                                        <div class="fw-semibold text-success" x-text="L(p.precio)"></div>
                                        <small x-text="p.existencia + ' en existencia'"></small>
                                    </div>
                                </div>
                            </template>
                            <div class="p-3 text-muted small" x-show="resultados.length === 0">
                                No hay productos con existencia que coincidan.
                            </div>
                        </div>

                        <small class="text-muted d-block mt-1">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Se propone el <strong>precio actual</strong>: el sugerido del viaje más reciente. Puedes cambiarlo en cada línea.
                        </small>
                    </div>

                    <div class="table-responsive">
                        <table class="tabla-lineas">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th style="width:150px">Precio unitario</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(linea, i) in lineas" :key="linea.producto.id">
                                    <tr class="alba-fila-entra" :data-producto="linea.producto.id">
                                        <td>
                                            <input type="hidden" :name="`lineas[${i}][producto_id]`" :value="linea.producto.id">
                                            <div class="fw-semibold" x-text="linea.producto.nombre"></div>
                                            <small class="text-muted"
                                                   x-text="(linea.producto.marca || 'Sin marca') + ' · ' + linea.producto.existencia + ' en existencia'"></small>
                                        </td>
                                        <td>
                                            <div class="cantidad-control">
                                                <button type="button" @click="cambiarCantidad(linea, -1)">−</button>
                                                <input type="number" class="form-control"
                                                       :name="`lineas[${i}][cantidad]`"
                                                       x-model.number="linea.cantidad"
                                                       inputmode="numeric"
                                                       min="1" :max="linea.producto.existencia" step="1">
                                                <button type="button" @click="cambiarCantidad(linea, 1)">+</button>
                                            </div>
                                            <div class="aviso-linea text-danger" x-show="linea.cantidad > linea.producto.existencia">
                                                Solo hay <span x-text="linea.producto.existencia"></span>.
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">L.</span>
                                                <input type="number" class="form-control"
                                                       :name="`lineas[${i}][precio_unitario]`"
                                                       x-model.number="linea.precio"
                                                       inputmode="decimal"
                                                       min="0" step="0.01">
                                            </div>
                                            <div class="aviso-linea text-muted">
                                                Actual: <a href="#" class="text-decoration-none"
                                                           @click.prevent="linea.precio = linea.producto.precio"
                                                           x-text="L(linea.producto.precio)"></a>
                                            </div>
                                            <div class="aviso-linea text-warning-emphasis"
                                                 x-show="linea.precio < linea.producto.precio && linea.precio >= costoUnitario(linea)">
                                                Rebaja de <span x-text="L(linea.producto.precio - linea.precio)"></span> c/u
                                            </div>
                                            <div class="aviso-linea text-danger fw-semibold" x-show="linea.precio < costoUnitario(linea)">
                                                <i class="fa-solid fa-triangle-exclamation"></i> Por debajo del costo
                                            </div>
                                        </td>
                                        <td class="text-end fw-semibold text-nowrap" x-text="L(subtotalLinea(linea))"></td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Quitar"
                                                    @click="quitar(linea, $el)">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <div class="vacio-lineas" x-show="lineas.length === 0">
                            <i class="fa-solid fa-cart-shopping fs-2 mb-2 d-block"></i>
                            Busca un producto arriba para agregarlo a la venta.
                        </div>
                    </div>
                </div>

                <div class="tarjeta">
                    <label for="observaciones">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" class="form-control" rows="2" maxlength="1000"
                              placeholder="Opcional: encargo, apartado, notas de la venta...">{{ old('observaciones') }}</textarea>
                </div>
            </div>

            {{-- DERECHA --}}
            <div class="col-12 col-xl-4">
                <div class="resumen-sticky">

                    <div class="tarjeta">
                        <div class="tarjeta-titulo"><i class="fa-solid fa-receipt me-1"></i> Resumen</div>

                        <div class="fila-total">
                            <span>Subtotal (<span x-text="unidades"></span> unid.)</span>
                            <strong x-text="L(subtotal)"></strong>
                        </div>

                        <div class="fila-total align-items-center">
                            <span>Descuento</span>
                            <div class="input-group input-group-sm" style="max-width: 140px">
                                <span class="input-group-text">L.</span>
                                <input type="number" name="descuento" class="form-control text-end"
                                       x-model.number="descuento" min="0" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                        <div class="aviso-linea text-danger text-end" x-show="descuentoNum > subtotal">
                            El descuento es mayor que el subtotal.
                        </div>

                        <div class="fila-total grande">
                            <span>Total</span>
                            <span x-text="L(total)"></span>
                        </div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-titulo"><i class="fa-solid fa-money-bill-wave me-1"></i> Pago</div>

                        <div class="formas-pago mb-3">
                            @foreach($formasPago as $forma)
                                <div>
                                    <input type="radio" name="forma_pago" id="pago_{{ $forma }}" value="{{ $forma }}" x-model="formaPago">
                                    <label for="pago_{{ $forma }}">
                                        <i class="fa-solid {{ ['Efectivo' => 'fa-money-bill', 'Transferencia' => 'fa-building-columns'][$forma] }}"></i>
                                        {{ $forma }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div x-show="formaPago === 'Efectivo'">
                            <label for="monto_recibido">Efectivo recibido</label>
                            <div class="input-group">
                                <span class="input-group-text">L.</span>
                                <input type="number" id="monto_recibido" name="monto_recibido" class="form-control"
                                       x-model.number="montoRecibido" min="0" step="0.01" placeholder="Opcional"
                                       :disabled="formaPago !== 'Efectivo'">
                            </div>
                            <div class="fila-total mt-2" x-show="montoRecibidoNum > 0">
                                <span>Cambio</span>
                                <strong :class="cambio < 0 ? 'text-danger' : 'text-success'"
                                        x-text="cambio < 0 ? 'Faltan ' + L(-cambio) : L(cambio)"></strong>
                            </div>
                        </div>

                        <div x-show="formaPago === 'Transferencia'" x-cloak>
                            <label class="d-block mb-2">Comprobante de la transferencia <span class="text-muted fw-normal">(opcional)</span></label>

                            <div class="tipo-referencia">
                                <div>
                                    <input type="radio" id="ref_numero" value="numero" x-model="tipoReferencia">
                                    <label for="ref_numero"><i class="fa-solid fa-hashtag"></i> N.º de transferencia</label>
                                </div>
                                <div>
                                    <input type="radio" id="ref_foto" value="foto" x-model="tipoReferencia">
                                    <label for="ref_foto"><i class="fa-solid fa-camera"></i> Subir foto</label>
                                </div>
                            </div>

                            <div x-show="tipoReferencia === 'numero'">
                                <input type="text" id="referencia_pago" name="referencia_pago" class="form-control"
                                       maxlength="100" placeholder="Ej.: 123456789"
                                       value="{{ old('referencia_pago') }}"
                                       :disabled="formaPago !== 'Transferencia' || tipoReferencia !== 'numero'">
                            </div>

                            <div x-show="tipoReferencia === 'foto'" x-cloak>
                                <input type="file" id="foto_transferencia" name="foto_transferencia" class="d-none"
                                       accept="image/jpeg,image/png,image/webp" x-ref="foto"
                                       @change="elegirFoto($event)"
                                       :disabled="formaPago !== 'Transferencia' || tipoReferencia !== 'foto'">

                                <label for="foto_transferencia" class="zona-foto" x-show="!fotoUrl">
                                    <i class="fa-solid fa-cloud-arrow-up fs-4 d-block mb-1"></i>
                                    Toca para elegir la foto o captura del comprobante
                                    <small class="d-block mt-1">JPG, PNG o WEBP · máximo 5 MB</small>
                                </label>

                                <div class="vista-foto" x-show="fotoUrl">
                                    <img :src="fotoUrl" alt="Comprobante de transferencia">
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="text-muted text-truncate" x-text="fotoNombre"></small>
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="quitarFoto()">
                                            <i class="fa-solid fa-xmark me-1"></i> Quitar
                                        </button>
                                    </div>
                                </div>

                                <div class="aviso-linea text-danger" x-show="errorFoto" x-text="errorFoto"></div>

                                @if($errors->has('foto_transferencia') || (old('forma_pago') === 'Transferencia' && old('tipo_referencia') === 'foto'))
                                    <div class="aviso-linea text-warning-emphasis" x-show="!fotoUrl">
                                        Vuelve a elegir la foto: por seguridad el navegador no la conserva al recargar.
                                    </div>
                                @endif
                            </div>

                            <input type="hidden" name="tipo_referencia" :value="tipoReferencia">
                        </div>
                    </div>

                    <div class="tarjeta">
                        <div class="tarjeta-titulo"><i class="fa-solid fa-lock me-1"></i> Solo para ti</div>
                        <div class="interno">
                            <div class="fila-total"><span>Costo de lo vendido</span><span x-text="L(costo)"></span></div>
                            <div class="fila-total">
                                <span>Utilidad</span>
                                <strong :class="utilidad < 0 ? 'text-danger' : 'text-success'" x-text="L(utilidad)"></strong>
                            </div>
                            <div class="fila-total"><span>Margen</span><span x-text="margen"></span></div>
                        </div>
                        <small class="text-muted d-block mt-2"></small>
                    </div>

                    <button type="submit" class="btn-guardar" :disabled="!puedeGuardar">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Registrar venta · <span x-text="L(total)"></span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function formularioVenta(config) {
        const normalizar = (t) => (t || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
        const redondear = (v) => Math.round((v + Number.EPSILON) * 100) / 100;
        const porId = new Map(config.productos.map((p) => [p.id, p]));

        return {
            productos: config.productos,
            lineas: [],
            busqueda: '',
            abiertoBuscador: false,
            seleccionado: 0,
            descuento: config.descuento,
            formaPago: config.formaPago,
            montoRecibido: config.montoRecibido,
            clienteId: config.clienteId,
            tipoReferencia: config.tipoReferencia,
            fotoUrl: null,
            fotoNombre: '',
            errorFoto: '',

            init() {
                (config.lineasPrevias || []).forEach((l) => {
                    const producto = porId.get(Number(l.producto_id));
                    if (producto) {
                        this.lineas.push({ producto, cantidad: Number(l.cantidad) || 1, precio: Number(l.precio_unitario) });
                    }
                });
            },

            get resultados() {
                const q = normalizar(this.busqueda);
                if (!q) return [];
                const palabras = q.split(/\s+/);
                return this.productos
                    .filter((p) => {
                        const texto = normalizar(p.nombre + ' ' + (p.marca || '') + ' ' + (p.categoria || ''));
                        return palabras.every((w) => texto.includes(w));
                    })
                    .slice(0, 12);
            },

            moverSeleccion(paso) {
                const n = this.resultados.length;
                if (!n) return;
                this.seleccionado = (this.seleccionado + paso + n) % n;
            },

            agregarSeleccionado() {
                const p = this.resultados[this.seleccionado];
                if (p) this.agregar(p);
            },

            agregar(producto) {
                const existente = this.lineas.find((l) => l.producto.id === producto.id);
                if (existente) {
                    existente.cantidad = Math.min(existente.cantidad + 1, producto.existencia);
                    this.destellar(producto.id);
                } else {
                    this.lineas.push({ producto, cantidad: 1, precio: producto.precio });
                }
                this.busqueda = '';
                this.seleccionado = 0;
                this.$refs.buscador.focus();
            },

            // Marca un instante la fila que cambió, para que se note dónde
            destellar(productoId) {
                const fila = this.$root.querySelector(`tr[data-producto="${productoId}"]`);
                if (!fila) return;
                fila.classList.remove('alba-fila-entra', 'alba-destello');
                void fila.offsetWidth; // reinicia la animación
                fila.classList.add('alba-destello');
            },

            // La fila sale por el mismo camino por el que entró y luego se quita
            quitar(linea, boton) {
                const fila = boton.closest('tr');
                const sacar = () => {
                    const i = this.lineas.indexOf(linea);
                    if (i !== -1) this.lineas.splice(i, 1);
                };

                if (!fila || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    sacar();
                    return;
                }

                fila.classList.remove('alba-fila-entra', 'alba-destello');
                fila.classList.add('alba-fila-sale');
                fila.addEventListener('animationend', sacar, { once: true });
                setTimeout(sacar, 260); // por si el navegador no avisa el fin
            },

            elegirFoto(evento) {
                const archivo = evento.target.files[0];
                this.errorFoto = '';

                if (!archivo) {
                    return;
                }

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(archivo.type)) {
                    this.errorFoto = 'El archivo debe ser una imagen JPG, PNG o WEBP.';
                    this.quitarFoto(false);
                    return;
                }

                if (archivo.size > 5 * 1024 * 1024) {
                    this.errorFoto = 'La foto pesa más de 5 MB.';
                    this.quitarFoto(false);
                    return;
                }

                if (this.fotoUrl) URL.revokeObjectURL(this.fotoUrl);
                this.fotoUrl = URL.createObjectURL(archivo);
                this.fotoNombre = archivo.name;
            },

            quitarFoto(limpiarError = true) {
                if (this.fotoUrl) URL.revokeObjectURL(this.fotoUrl);
                this.fotoUrl = null;
                this.fotoNombre = '';
                this.$refs.foto.value = '';
                if (limpiarError) this.errorFoto = '';
            },

            cambiarCantidad(linea, paso) {
                linea.cantidad = Math.max(1, Math.min(linea.producto.existencia, (Number(linea.cantidad) || 0) + paso));
            },

            // Costo real: las unidades salen primero del viaje más antiguo.
            costoLinea(linea) {
                let restante = Number(linea.cantidad) || 0;
                let costo = 0;
                for (const lote of linea.producto.lotes) {
                    if (restante <= 0) break;
                    const tomar = Math.min(restante, lote.existencia);
                    costo += tomar * lote.costo;
                    restante -= tomar;
                }
                return costo;
            },

            costoUnitario(linea) {
                const cantidad = Number(linea.cantidad) || 1;
                return this.costoLinea({ ...linea, cantidad }) / cantidad;
            },

            subtotalLinea(linea) {
                return redondear((Number(linea.cantidad) || 0) * (Number(linea.precio) || 0));
            },

            get unidades() {
                return this.lineas.reduce((t, l) => t + (Number(l.cantidad) || 0), 0);
            },

            get subtotal() {
                return redondear(this.lineas.reduce((t, l) => t + this.subtotalLinea(l), 0));
            },

            get descuentoNum() {
                return Number(this.descuento) || 0;
            },

            get total() {
                return redondear(Math.max(0, this.subtotal - this.descuentoNum));
            },

            get montoRecibidoNum() {
                return Number(this.montoRecibido) || 0;
            },

            get cambio() {
                return redondear(this.montoRecibidoNum - this.total);
            },

            get costo() {
                return redondear(this.lineas.reduce((t, l) => t + this.costoLinea(l), 0));
            },

            get utilidad() {
                return redondear(this.total - this.costo);
            },

            get margen() {
                return this.total > 0 ? Math.round(this.utilidad / this.total * 100) + ' %' : '—';
            },

            get puedeGuardar() {
                const lineasOk = this.lineas.length > 0 && this.lineas.every((l) =>
                    Number(l.cantidad) >= 1 && Number(l.cantidad) <= l.producto.existencia && Number(l.precio) >= 0 && l.precio !== '');
                const pagoOk = this.formaPago !== 'Efectivo' || this.montoRecibidoNum === 0 || this.cambio >= 0;
                return lineasOk && pagoOk && this.descuentoNum <= this.subtotal;
            },

            async confirmar() {
                if (!this.puedeGuardar) return;

                const cliente = this.clienteId
                    ? document.querySelector('#cliente_id option:checked').textContent.trim()
                    : (document.getElementById('cliente_nombre').value.trim() || 'Consumidor final');

                const mensaje = `${this.unidades} unidad(es) · ${this.formaPago} · ${cliente}`;

                let ok;
                if (window.Swal) {
                    const r = await Swal.fire({
                        title: '¿Registrar venta por ' + this.L(this.total) + '?',
                        text: mensaje,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, registrar',
                        cancelButtonText: 'Revisar',
                        confirmButtonColor: '#d96b91',
                    });
                    ok = r.isConfirmed;
                } else {
                    ok = confirm('¿Registrar venta por ' + this.L(this.total) + '?\n' + mensaje);
                }

                if (ok) this.$refs.formulario.submit();
            },

            L(v) {
                return 'L. ' + Number(v || 0).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
        };
    }
</script>

@endsection
