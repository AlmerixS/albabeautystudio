@extends('layouts.app')

@section('title', 'Parámetros de compra')

@section('content')

<style>
    .config-hero {
        background: linear-gradient(135deg, #fff8e6, #ffffff);
        border: 0;
        border-radius: 20px;
    }

    .config-icono {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #fff0c2;
        color: #b7791f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
    }

    .config-card {
        border: 0;
        border-radius: 18px;
    }

    .titulo-seccion {
        font-size: .9rem;
        font-weight: 700;
        color: #495057;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: .25rem;
    }

    .formula {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: .88rem;
    }

    .formula li {
        margin-bottom: 4px;
    }

    .formula code {
        color: #0d6efd;
        background: transparent;
        font-weight: 600;
    }

    .ejemplo {
        background: #f0f7ff;
        border: 1px dashed #9ec5fe;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: .88rem;
    }

    .categoria-icono {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #f1f3f5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #6f42c1;
        flex-shrink: 0;
    }

    .categoria-fila.inactiva {
        opacity: .55;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .config-hero {
        background: linear-gradient(135deg, #342e21, #211f24);
    }

    [data-bs-theme="dark"] .config-icono {
        background: #4c4530;
        color: #e9bd7c;
    }

    [data-bs-theme="dark"] .titulo-seccion {
        color: #c9ced2;
    }

    [data-bs-theme="dark"] .formula {
        background: #16181a;
    }

    [data-bs-theme="dark"] .formula code {
        color: #79a8ec;
    }

    [data-bs-theme="dark"] .ejemplo {
        background: #212934;
        border: 1px dashed #39424f;
    }

    [data-bs-theme="dark"] .categoria-icono {
        background: #151618;
        color: #a78cd9;
    }
</style>

<div class="container my-4">

    {{-- Encabezado --}}
    <div class="card config-hero shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center">
                <span class="config-icono me-3">
                    <i class="fa-solid fa-sliders"></i>
                </span>

                <div>
                    <h2 class="mb-1">Parámetros de compra</h2>
                    <p class="text-muted mb-0">
                        Valores con los que se llena cada viaje nuevo y categorías de productos.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="fa-solid fa-circle-check me-1"></i>
            {{ session('success') }}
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

    <div class="row g-4">

        {{-- Valores por defecto --}}
        <div class="col-12 col-lg-6">
            <div class="card config-card shadow-sm h-100">
                <div class="card-body p-3 p-md-4"
                     x-data="{
                        tc: {{ (float) $parametros->tipo_cambio }},
                        isv: {{ (float) $parametros->porcentaje_isv_usa }},
                        gasto: {{ (float) $parametros->porcentaje_gasto }},
                        mult: {{ (float) $parametros->multiplicador_venta }},
                        get costo() {
                            const l = 10 * (1 + this.isv / 100) * this.tc;
                            return l * (1 + this.gasto / 100);
                        },
                        dinero(v) {
                            return 'L. ' + (isFinite(v) ? v : 0).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                     }">

                    <p class="titulo-seccion">
                        <i class="fa-solid fa-calculator text-warning me-1"></i>
                        Valores por defecto
                    </p>
                    <p class="small text-muted">
                        Cada viaje copia estos valores al crearse y luego se pueden ajustar en ese viaje.
                        Cambiarlos aquí <strong>no modifica</strong> los viajes que ya existen.
                    </p>

                    <form action="{{ route('configuracion.compras.parametros') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-6">
                                <label for="tipo_cambio" class="form-label fw-semibold">
                                    Dólar a lempiras
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">L.</span>
                                    <input type="number" step="0.0001" min="0.0001"
                                           id="tipo_cambio" name="tipo_cambio"
                                           class="form-control"
                                           x-model.number="tc"
                                           value="{{ old('tipo_cambio', $parametros->tipo_cambio) }}"
                                           required>
                                </div>
                            </div>

                            <div class="col-6">
                                <label for="porcentaje_isv_usa" class="form-label fw-semibold">
                                    Impuesto USA
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" max="100"
                                           id="porcentaje_isv_usa" name="porcentaje_isv_usa"
                                           class="form-control"
                                           x-model.number="isv"
                                           value="{{ old('porcentaje_isv_usa', $parametros->porcentaje_isv_usa) }}"
                                           required>
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>

                            <div class="col-6">
                                <label for="porcentaje_gasto" class="form-label fw-semibold">
                                    Gastos del viaje
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" max="100"
                                           id="porcentaje_gasto" name="porcentaje_gasto"
                                           class="form-control"
                                           x-model.number="gasto"
                                           value="{{ old('porcentaje_gasto', $parametros->porcentaje_gasto) }}"
                                           required>
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>

                            <div class="col-6">
                                <label for="multiplicador_venta" class="form-label fw-semibold">
                                    Margen de venta
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">×</span>
                                    <input type="number" step="0.01" min="0.01"
                                           id="multiplicador_venta" name="multiplicador_venta"
                                           class="form-control"
                                           x-model.number="mult"
                                           value="{{ old('multiplicador_venta', $parametros->multiplicador_venta) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="ejemplo mt-4">
                            <strong><i class="fa-solid fa-lightbulb text-warning me-1"></i> Ejemplo:</strong>
                            un producto de <strong>$10.00</strong> cuesta
                            <strong x-text="dinero(costo)"></strong>
                            puesto en Honduras y se sugiere venderlo en
                            <strong class="text-success" x-text="dinero(costo * mult)"></strong>.
                        </div>

                        <div class="formula mt-3">
                            <div class="fw-semibold mb-2">Cómo se calcula cada producto</div>
                            <ol class="mb-0 ps-3">
                                <li>Precio $ + <code>impuesto USA</code> = valor neto $</li>
                                <li>Valor neto $ × <code>dólar</code> = precio en lempiras</li>
                                <li>Precio en lempiras + <code>gastos</code> = costo por producto</li>
                                <li>Costo × <code>margen</code> = precio de venta sugerido</li>
                            </ol>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-warning px-4">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                Guardar valores
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Categorías --}}
        <div class="col-12 col-lg-6">
            <div class="card config-card shadow-sm h-100">
                <div class="card-body p-3 p-md-4">
                    <p class="titulo-seccion">
                        <i class="fa-solid fa-layer-group text-primary me-1"></i>
                        Categorías
                    </p>
                    <p class="small text-muted">
                        Son las pestañas de cada viaje, como las hojas del Excel.
                        Una categoría desactivada no se borra: solo deja de aparecer al registrar productos.
                    </p>

                    <div class="d-flex flex-column gap-2">
                        @foreach($categorias as $categoria)
                            <div class="categoria-fila border rounded-3 p-2 {{ $categoria->activo ? '' : 'inactiva' }}"
                                 x-data="{ editando: false }">

                                <div x-show="!editando">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="categoria-icono">
                                        <i class="fa-solid {{ $categoria->icono }}"></i>
                                    </span>

                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">
                                            {{ $categoria->nombre }}
                                            @unless($categoria->activo)
                                                <span class="badge bg-secondary-subtle text-secondary ms-1">Inactiva</span>
                                            @endunless
                                        </div>
                                        <small class="text-muted">
                                            {{ $categoria->productos_count }} producto(s) en el catálogo
                                        </small>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            title="Editar" @click="editando = true">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <form action="{{ route('configuracion.categorias.estado', $categoria) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-sm {{ $categoria->activo ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $categoria->activo ? 'Desactivar' : 'Activar' }}">
                                            <i class="fa-solid {{ $categoria->activo ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                        </button>
                                    </form>
                                </div>
                                </div>

                                <div x-show="editando" x-cloak>
                                <form action="{{ route('configuracion.categorias.update', $categoria) }}"
                                      method="POST"
                                      class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PUT')

                                    <select name="icono" class="form-select form-select-sm" style="max-width: 150px">
                                        @foreach($iconos as $clase => $etiqueta)
                                            <option value="{{ $clase }}" @selected($categoria->icono === $clase)>
                                                {{ $etiqueta }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <input type="text" name="nombre" class="form-control form-control-sm"
                                           value="{{ $categoria->nombre }}" required maxlength="100">

                                    <button type="submit" class="btn btn-sm btn-primary" title="Guardar">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light" title="Cancelar"
                                            @click="editando = false">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('configuracion.categorias.store') }}" method="POST"
                          class="border-top mt-3 pt-3">
                        @csrf
                        <label class="form-label fw-semibold small">Nueva categoría</label>
                        <div class="d-flex gap-2">
                            <select name="icono" class="form-select" style="max-width: 150px">
                                @foreach($iconos as $clase => $etiqueta)
                                    <option value="{{ $clase }}">{{ $etiqueta }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="nombre" class="form-control"
                                   placeholder="Ej.: Perfumes" required maxlength="100">
                            <button type="submit" class="btn btn-primary text-nowrap">
                                <i class="fa-solid fa-plus me-1"></i>
                                Agregar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
