@extends('layouts.app')

@section('title', 'Agregar productos al viaje')

@section('content')

<style>
    .captura-hero {
        background: linear-gradient(135deg, #ecfdf3, #ffffff);
        border: 0;
        border-radius: 20px;
    }

    .captura-icono {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #d1fadf;
        color: #198754;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        flex-shrink: 0;
    }

    .captura-card {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
    }

    .tabla-captura {
        min-width: 1050px;
    }

    .tabla-captura thead th {
        background: #f8f9fa;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-size: .72rem;
        white-space: nowrap;
        border-bottom: 0;
        vertical-align: bottom;
    }

    .tabla-captura td {
        padding: 6px 4px;
        vertical-align: middle;
    }

    .tabla-captura td:first-child {
        padding-left: 14px;
    }

    .tabla-captura .form-control,
    .tabla-captura .form-select {
        font-size: .9rem;
        padding: .35rem .5rem;
    }

    .col-calculado {
        background: #fffdf2;
        text-align: right;
        white-space: nowrap;
        font-size: .9rem;
    }

    .tabla-captura thead th.col-calculado {
        background: #fff3cd;
        color: #8a6d1b;
    }

    .tabla-captura tfoot td {
        background: #fff8e6;
        font-weight: 700;
        border-top: 2px solid #ffe69c;
    }

    .num-fila {
        color: #adb5bd;
        font-size: .8rem;
        width: 28px;
    }

    .producto-conocido {
        font-size: .72rem;
        color: #198754;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .captura-hero {
        background: linear-gradient(135deg, #213428, #211f24);
    }

    [data-bs-theme="dark"] .captura-icono {
        background: #304d3a;
        color: #7ee7b6;
    }

    [data-bs-theme="dark"] .tabla-captura thead th {
        background: #16181a;
        color: #abb1b6;
    }

    [data-bs-theme="dark"] .col-calculado {
        background: #343121;
    }

    [data-bs-theme="dark"] .tabla-captura thead th.col-calculado {
        background: #342f21;
        color: #e6cb7f;
    }

    [data-bs-theme="dark"] .tabla-captura tfoot td {
        background: #342e21;
        border-top: 2px solid #4f4a39;
    }

    [data-bs-theme="dark"] .num-fila {
        color: #96a1ab;
    }

    [data-bs-theme="dark"] .producto-conocido {
        color: #7ee7b6;
    }
</style>

@php
    $filasIniciales = old('filas');
@endphp

<div class="container-fluid container-xl my-4"
     x-data="capturaProductos({
        parametros: {
            tc: {{ (float) $compra->tipo_cambio }},
            isv: {{ (float) $compra->porcentaje_isv_usa }},
            gasto: {{ (float) $compra->porcentaje_gasto }},
            mult: {{ (float) $compra->multiplicador_venta }},
        },
        categoriaInicial: @js($categoriaInicial ? (string) $categoriaInicial : ''),
        catalogo: @js($catalogo->map(fn ($p) => ['nombre' => $p->nombre, 'marca' => $p->marca, 'categoria_id' => $p->categoria_id ? (string) $p->categoria_id : ''])),
        filas: @js($filasIniciales),
     })">

    {{-- Encabezado --}}
    <div class="card captura-hero shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                <div class="d-flex align-items-center">
                    <span class="captura-icono me-3">
                        <i class="fa-solid fa-table-list"></i>
                    </span>
                    <div>
                        <h2 class="mb-1">Agregar productos</h2>
                        <p class="text-muted mb-0">
                            {{ $compra->nombre }} · escribe como en el Excel; los cálculos salen solos.
                        </p>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 align-self-md-center small">
                    <span class="badge bg-white text-dark border px-3 py-2">Dólar L. {{ (float) $compra->tipo_cambio }}</span>
                    <span class="badge bg-white text-dark border px-3 py-2">Impuesto {{ (float) $compra->porcentaje_isv_usa }}%</span>
                    <span class="badge bg-white text-dark border px-3 py-2">Gastos {{ (float) $compra->porcentaje_gasto }}%</span>
                    <span class="badge bg-white text-dark border px-3 py-2">Margen × {{ (float) $compra->multiplicador_venta }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Errores --}}
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <strong><i class="fa-solid fa-circle-exclamation me-1"></i> Revisa estas filas:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('compras.detalles.store', $compra) }}" method="POST"
          @submit="limpiarAntesDeEnviar($event)"
          @keydown.enter="enter($event)">
        @csrf

        <div class="card captura-card shadow-sm">

            <div class="p-3 border-bottom d-flex flex-wrap align-items-center gap-3">
                <label for="categoria_defecto" class="fw-semibold small mb-0">
                    <i class="fa-solid fa-layer-group text-primary me-1"></i>
                    Categoría para las filas nuevas
                </label>
                <select id="categoria_defecto" class="form-select form-select-sm w-auto"
                        x-model="categoriaDefecto">
                    <option value="">Sin categoría</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-sm btn-outline-secondary"
                        @click="aplicarCategoriaATodas()">
                    Aplicar a todas las filas
                </button>
                <small class="text-muted ms-md-auto">
                    <i class="fa-solid fa-keyboard me-1"></i>
                    <kbd>Enter</kbd> en el precio agrega otra fila
                </small>
            </div>

            <datalist id="catalogo-productos">
                @foreach($catalogo as $producto)
                    <option value="{{ $producto->nombre }}">{{ $producto->marca }}</option>
                @endforeach
            </datalist>

            <div class="table-responsive">
                <table class="table tabla-captura align-middle mb-0">
                    <thead>
                        <tr>
                            <th></th>
                            <th style="min-width: 240px">Descripción del producto</th>
                            <th style="width: 130px">Marca</th>
                            <th style="width: 150px">Categoría</th>
                            <th style="width: 80px">Cantidad</th>
                            <th style="width: 110px">Precio $</th>
                            <th class="col-calculado">Costo c/u</th>
                            <th class="col-calculado">Venta sugerida</th>
                            <th class="col-calculado">Utilidad total</th>
                            <th class="col-calculado">Costo total</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        <template x-for="(fila, i) in filas" :key="fila.id">
                            <tr>
                                <td class="num-fila" x-text="i + 1"></td>

                                <td>
                                    <input type="text" class="form-control"
                                           :name="`filas[${i}][nombre]`"
                                           x-model="fila.nombre"
                                           @change="completarDesdeCatalogo(fila)"
                                           list="catalogo-productos"
                                           placeholder="Ej.: Jabón CeraVe verde claro"
                                           maxlength="255"
                                           autocomplete="off"
                                           :data-fila="i">
                                    <div class="producto-conocido" x-show="fila.conocido" x-cloak>
                                        <i class="fa-solid fa-circle-check"></i>
                                        Ya está en el catálogo como
                                        <strong x-text="fila.conocido"></strong>
                                    </div>
                                </td>

                                <td>
                                    <input type="text" class="form-control"
                                           :name="`filas[${i}][marca]`"
                                           x-model="fila.marca"
                                           maxlength="255">
                                </td>

                                <td>
                                    <select class="form-select"
                                            :name="`filas[${i}][categoria_id]`"
                                            x-model="fila.categoria_id">
                                        <option value="">Sin categoría</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number" class="form-control text-center"
                                           :name="`filas[${i}][cantidad]`"
                                           x-model="fila.cantidad"
                                           min="1" step="1">
                                </td>

                                <td>
                                    <input type="number" class="form-control text-end"
                                           :name="`filas[${i}][precio_compra_usd]`"
                                           x-model="fila.precio_compra_usd"
                                           min="0.01" step="0.01"
                                           data-ultimo-campo>
                                </td>

                                <td class="col-calculado" x-text="calc(fila) ? L(calc(fila).costo) : '—'"></td>
                                <td class="col-calculado text-success fw-semibold" x-text="calc(fila) ? L(calc(fila).venta) : '—'"></td>
                                <td class="col-calculado text-info" x-text="calc(fila) ? L(calc(fila).utilidadTotal) : '—'"></td>
                                <td class="col-calculado" x-text="calc(fila) ? L(calc(fila).costoTotal) : '—'"></td>

                                <td class="pe-3">
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            title="Quitar fila"
                                            @click="quitarFila(i)">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>

                    <tfoot>
                        <tr>
                            <td></td>
                            <td colspan="3">
                                Totales
                                <span class="fw-normal text-muted small" x-text="'(' + totales.productos + ' producto(s))'"></span>
                            </td>
                            <td class="text-center" x-text="totales.unidades"></td>
                            <td class="text-end" x-text="USD(totales.usd)"></td>
                            <td></td>
                            <td class="text-end text-success" x-text="L(totales.venta)"></td>
                            <td class="text-end text-info" x-text="L(totales.utilidad)"></td>
                            <td class="text-end" x-text="L(totales.costo)"></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="p-3 border-top">
                <button type="button" class="btn btn-outline-success btn-sm" @click="agregarFila(true)">
                    <i class="fa-solid fa-plus me-1"></i>
                    Agregar fila
                </button>
                <button type="button" class="btn btn-outline-success btn-sm" @click="agregarVarias(5)">
                    + 5 filas
                </button>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mt-3">
            <a href="{{ route('compras.show', $compra) }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Volver al viaje
            </a>

            <button type="submit" class="btn btn-success px-4" :disabled="totales.productos === 0">
                <i class="fa-solid fa-floppy-disk me-1"></i>
                Guardar <span x-text="totales.productos"></span> producto(s)
            </button>
        </div>
    </form>
</div>

<script>
    function capturaProductos(config) {
        // Igual que Producto::normalizarNombre: sin tildes, mayúsculas y sin espacios de más.
        const normalizar = (texto) => (texto || '')
            .normalize('NFD')
            .replace(/[̀-ͯ]/g, '')
            .trim()
            .replace(/\s+/g, ' ')
            .toUpperCase();
        const redondear = (valor, decimales = 2) => {
            const factor = Math.pow(10, decimales);
            return Math.round((valor + Number.EPSILON) * factor) / factor;
        };

        const catalogo = new Map(config.catalogo.map((p) => [normalizar(p.nombre), p]));
        let siguienteId = 1;

        return {
            parametros: config.parametros,
            categoriaDefecto: config.categoriaInicial,
            filas: [],

            init() {
                const previas = Array.isArray(config.filas) ? config.filas : Object.values(config.filas || {});

                if (previas.length) {
                    previas.forEach((f) => this.filas.push(this.nuevaFila(f)));
                    this.filas.forEach((f) => f.conocido = catalogo.get(normalizar(f.nombre))?.nombre ?? false);
                } else {
                    this.agregarVarias(3, false);
                }
            },

            nuevaFila(datos = {}) {
                return {
                    id: siguienteId++,
                    nombre: datos.nombre ?? '',
                    marca: datos.marca ?? '',
                    categoria_id: datos.categoria_id ?? this.categoriaDefecto,
                    cantidad: datos.cantidad ?? '',
                    precio_compra_usd: datos.precio_compra_usd ?? '',
                    conocido: false,
                };
            },

            agregarFila(enfocar = false) {
                this.filas.push(this.nuevaFila());

                if (enfocar) {
                    const indice = this.filas.length - 1;
                    this.$nextTick(() => {
                        this.$root.querySelector(`input[data-fila="${indice}"]`)?.focus();
                    });
                }
            },

            agregarVarias(cantidad, enfocar = true) {
                for (let i = 0; i < cantidad; i++) {
                    this.agregarFila(enfocar && i === 0);
                }
            },

            quitarFila(indice) {
                this.filas.splice(indice, 1);

                if (!this.filas.length) {
                    this.agregarFila();
                }
            },

            aplicarCategoriaATodas() {
                this.filas.forEach((f) => f.categoria_id = this.categoriaDefecto);
            },

            completarDesdeCatalogo(fila) {
                const producto = catalogo.get(normalizar(fila.nombre));
                fila.conocido = producto ? producto.nombre : false;

                if (!producto) {
                    return;
                }

                if (!fila.marca && producto.marca) {
                    fila.marca = producto.marca;
                }

                if (producto.categoria_id) {
                    fila.categoria_id = producto.categoria_id;
                }
            },

            // Misma fórmula que CalculadoraCompraService (y que el Excel).
            calc(fila) {
                const cantidad = parseInt(fila.cantidad, 10);
                const precio = parseFloat(fila.precio_compra_usd);

                if (!(cantidad > 0) || !(precio > 0)) {
                    return null;
                }

                // Todos los decimales, como Excel; se redondea solo al mostrar.
                const p = this.parametros;
                const neto = precio * (1 + p.isv / 100);
                const enLempiras = neto * p.tc;
                const costoExacto = enLempiras * (1 + p.gasto / 100);
                const ventaExacta = costoExacto * p.mult;
                const utilidad = ventaExacta - costoExacto;
                const costo = redondear(costoExacto);
                const venta = redondear(ventaExacta);

                return {
                    costo,
                    venta,
                    utilidadTotal: redondear(utilidad * cantidad),
                    costoTotal: redondear(costoExacto * cantidad),
                    usdTotal: redondear(precio * cantidad),
                    cantidad,
                };
            },

            get totales() {
                return this.filas.reduce((t, fila) => {
                    const c = this.calc(fila);

                    if (c) {
                        t.productos++;
                        t.unidades += c.cantidad;
                        t.usd += c.usdTotal;
                        t.costo += c.costoTotal;
                        t.venta += c.venta * c.cantidad;
                        t.utilidad += c.utilidadTotal;
                    }

                    return t;
                }, { productos: 0, unidades: 0, usd: 0, costo: 0, venta: 0, utilidad: 0 });
            },

            // Enter en el precio agrega fila; en otros campos pasa al siguiente.
            enter(evento) {
                const campo = evento.target;

                if (campo.tagName === 'BUTTON' || campo.type === 'submit') {
                    return;
                }

                evento.preventDefault();

                if (campo.hasAttribute('data-ultimo-campo')) {
                    const fila = campo.closest('tr');
                    const esUltima = fila && !fila.nextElementSibling;

                    if (esUltima) {
                        this.agregarFila(true);
                    } else {
                        fila.nextElementSibling.querySelector('input[data-fila]')?.focus();
                    }

                    return;
                }

                const campos = [...campo.closest('tr').querySelectorAll('input, select')];
                const siguiente = campos[campos.indexOf(campo) + 1];
                siguiente?.focus();
            },

            // Las filas vacías no se envían.
            limpiarAntesDeEnviar(evento) {
                this.filas = this.filas.filter((f) =>
                    f.nombre.trim() !== '' || String(f.cantidad).trim() !== '' || String(f.precio_compra_usd).trim() !== ''
                );

                if (!this.filas.length) {
                    evento.preventDefault();
                    this.agregarFila(true);
                }
            },

            L(v) {
                return 'L. ' + Number(v).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },

            USD(v) {
                return '$ ' + Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
        };
    }
</script>

@endsection
