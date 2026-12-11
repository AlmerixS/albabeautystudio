{{--
    Campos del viaje, compartidos por crear y editar.
    Espera $valores: un Compra (editar) o ParametroCompra (crear) con los parámetros de cálculo.
    $compra es opcional (solo al editar).
--}}

@php
    $compra = $compra ?? null;
    $productosEnViaje = $compra?->detalles_count ?? 0;
@endphp

<style>
    .seccion-formulario {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 20px;
    }

    .titulo-seccion {
        font-size: .9rem;
        font-weight: 700;
        color: #495057;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 1rem;
    }

    .campo-calculo {
        background: #fffdf2;
        border: 1px solid #ffe69c;
        border-radius: 12px;
        padding: 16px;
    }

    .ejemplo-calculo {
        background: #ffffff;
        border: 1px dashed #ffd666;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: .88rem;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .seccion-formulario {
        background: #16181a;
    }

    [data-bs-theme="dark"] .titulo-seccion {
        color: #c9ced2;
    }

    [data-bs-theme="dark"] .campo-calculo {
        background: #343121;
        border: 1px solid #4f4a39;
    }

    [data-bs-theme="dark"] .ejemplo-calculo {
        background: #211f24;
    }
</style>

{{-- Datos generales --}}
<div class="seccion-formulario mb-4">
    <p class="titulo-seccion">
        <i class="fa-solid fa-circle-info text-primary me-1"></i>
        Datos del viaje
    </p>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="nombre" class="form-label fw-semibold">
                Nombre del viaje <span class="text-danger">*</span>
            </label>
            <input type="text" id="nombre" name="nombre"
                   class="form-control @error('nombre') is-invalid @enderror"
                   placeholder="Ej.: Compras septiembre 2026"
                   value="{{ old('nombre', $compra?->nombre) }}"
                   required>
        </div>

        <div class="col-12 col-md-6">
            <label for="fecha" class="form-label fw-semibold">
                Fecha de compra <span class="text-danger">*</span>
            </label>
            <input type="date" id="fecha" name="fecha"
                   class="form-control @error('fecha') is-invalid @enderror"
                   value="{{ old('fecha', $compra?->fecha?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="col-12 col-md-6">
            <label for="pais" class="form-label fw-semibold">País</label>
            <input type="text" id="pais" name="pais" class="form-control"
                   value="{{ old('pais', $compra?->pais ?? 'Estados Unidos') }}">
        </div>

        <div class="col-12 col-md-6">
            <label for="ciudad" class="form-label fw-semibold">Ciudad</label>
            <input type="text" id="ciudad" name="ciudad" class="form-control"
                   placeholder="Ej.: Miami"
                   value="{{ old('ciudad', $compra?->ciudad) }}">
        </div>
    </div>
</div>

{{-- Parámetros de cálculo --}}
<div class="campo-calculo mb-4"
     x-data="{
        tc: {{ (float) old('tipo_cambio', $valores->tipo_cambio) }},
        isv: {{ (float) old('porcentaje_isv_usa', $valores->porcentaje_isv_usa) }},
        gasto: {{ (float) old('porcentaje_gasto', $valores->porcentaje_gasto) }},
        mult: {{ (float) old('multiplicador_venta', $valores->multiplicador_venta) }},
        get costo() { return 10 * (1 + this.isv / 100) * this.tc * (1 + this.gasto / 100); },
        dinero(v) {
            return 'L. ' + (isFinite(v) ? v : 0).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
     }">

    <p class="titulo-seccion mb-1">
        <i class="fa-solid fa-calculator text-warning me-1"></i>
        Parámetros de cálculo
    </p>

    <p class="small text-muted">
        @if($compra)
            Si cambias alguno de estos valores, se recalculan los productos de este viaje.
        @else
            Vienen de <a href="{{ route('configuracion.compras') }}">Parámetros de compra</a>.
            Ajústalos si en este viaje el dólar u otro valor fue distinto.
        @endif
    </p>

    <input type="hidden" name="moneda" value="USD">

    <div class="row g-3">
        <div class="col-6 col-md-3">
            <label for="tipo_cambio" class="form-label fw-semibold">
                Dólar a lempiras <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text">L.</span>
                <input type="number" id="tipo_cambio" name="tipo_cambio"
                       step="0.0001" min="0.0001"
                       class="form-control @error('tipo_cambio') is-invalid @enderror"
                       x-model.number="tc"
                       required>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <label for="porcentaje_isv_usa" class="form-label fw-semibold">
                Impuesto USA <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="number" id="porcentaje_isv_usa" name="porcentaje_isv_usa"
                       step="0.01" min="0" max="100"
                       class="form-control @error('porcentaje_isv_usa') is-invalid @enderror"
                       x-model.number="isv"
                       required>
                <span class="input-group-text">%</span>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <label for="porcentaje_gasto" class="form-label fw-semibold">
                Gastos <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="number" id="porcentaje_gasto" name="porcentaje_gasto"
                       step="0.01" min="0" max="100"
                       class="form-control @error('porcentaje_gasto') is-invalid @enderror"
                       x-model.number="gasto"
                       required>
                <span class="input-group-text">%</span>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <label for="multiplicador_venta" class="form-label fw-semibold">
                Margen de venta <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text">×</span>
                <input type="number" id="multiplicador_venta" name="multiplicador_venta"
                       step="0.01" min="0.01"
                       class="form-control @error('multiplicador_venta') is-invalid @enderror"
                       x-model.number="mult"
                       required>
            </div>
        </div>
    </div>

    <div class="ejemplo-calculo mt-3">
        <i class="fa-solid fa-lightbulb text-warning me-1"></i>
        Con estos valores, un producto de <strong>$10.00</strong> cuesta
        <strong x-text="dinero(costo)"></strong> y se sugiere venderlo en
        <strong class="text-success" x-text="dinero(costo * mult)"></strong>.
    </div>

    @if($productosEnViaje > 0)
        <div class="alert alert-warning border-0 small mt-3 mb-0">
            <i class="fa-solid fa-rotate me-1"></i>
            Este viaje tiene <strong>{{ $productosEnViaje }} producto(s)</strong>.
            Si cambias el dólar, el impuesto, los gastos o el margen, todos se recalculan
            (y también el costo de lo que ya se vendió de este viaje).
        </div>
    @endif
</div>

{{-- Observaciones --}}
<div class="mb-4">
    <label for="observaciones" class="form-label fw-semibold">Observaciones</label>
    <textarea id="observaciones" name="observaciones" class="form-control" rows="3"
              placeholder="Notas sobre el viaje, gastos especiales o proveedores...">{{ old('observaciones', $compra?->observaciones) }}</textarea>
</div>
