@extends('layouts.app')

@section('title', 'Venta ' . $venta->numero)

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

    .dato small {
        display: block;
        color: #999;
        font-size: 12px;
    }

    .dato strong {
        color: #333;
    }

    .tabla-venta {
        width: 100%;
        font-size: 14px;
    }

    .tabla-venta th {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        padding: 8px;
        border-bottom: 1px solid #f0dce3;
        white-space: nowrap;
    }

    .tabla-venta td {
        padding: 12px 8px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: top;
    }

    .origen {
        font-size: 12px;
        color: #999;
        margin-top: 3px;
    }

    .origen a {
        color: #c4577d;
        text-decoration: none;
    }

    .fila-total {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
    }

    .fila-total.grande {
        border-top: 2px solid #f0dce3;
        margin-top: 6px;
        padding-top: 10px;
        font-size: 22px;
        font-weight: 800;
        color: #c4577d;
    }

    .estado-venta {
        border-radius: 50px;
        padding: 5px 12px;
        font-size: 13px;
        font-weight: 700;
    }

    .estado-venta.completada { background: #e8f7ee; color: #2e8b57; }
    .estado-venta.anulada { background: #fbeaea; color: #c44b4b; }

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

    .interno {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .anulada-texto {
        text-decoration: line-through;
        color: #aaa;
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

    [data-bs-theme="dark"] .tarjeta {
        background: #211f24;
        border: 1px solid #3b3b3b;
    }

    [data-bs-theme="dark"] .tarjeta-titulo {
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .dato small {
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .dato strong {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .tabla-venta th {
        color: #a8a8a8;
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .tabla-venta td {
        border-bottom: 1px solid #393939;
    }

    [data-bs-theme="dark"] .origen {
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .origen a {
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .fila-total.grande {
        border-top: 2px solid #47333a;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .estado-venta.completada {
        background: #213328;
        color: #8cd9ae;
    }

    [data-bs-theme="dark"] .estado-venta.anulada {
        background: #342121;
        color: #d98c8c;
    }

    [data-bs-theme="dark"] .interno {
        background: #16181a;
    }

    [data-bs-theme="dark"] .anulada-texto {
        color: #a3a3a3;
    }
</style>

@php
    $L = fn ($v) => 'L. ' . number_format((float) $v, 2);
    $margen = (float) $venta->total > 0 ? round($venta->utilidad / (float) $venta->total * 100) . ' %' : '—';
@endphp

<div class="venta-container" x-data="{ anulando: false }">

    <div class="venta-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h1>🛍️ Venta {{ $venta->numero }}</h1>
                <span class="estado-venta {{ $venta->estado }}">{{ ucfirst($venta->estado) }}</span>
            </div>
            <p class="text-muted mb-0 mt-1">
                {{ $venta->fecha->format('d/m/Y h:i A') }} · {{ $venta->nombre_cliente }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
                <i class="fa-solid fa-arrow-left me-1"></i> Ventas
            </a>
            @unless($venta->anulada)
                <a href="{{ route('ventas.comprobante', $venta) }}" target="_blank" class="btn btn-rosa">
                    <i class="fa-solid fa-print me-1"></i> Comprobante
                </a>
                <button type="button" class="btn btn-outline-danger" style="border-radius:10px" @click="anulando = !anulando">
                    <i class="fa-solid fa-ban me-1"></i> Anular
                </button>
            @endunless
            <a href="{{ route('ventas.create') }}" class="btn btn-outline-secondary" style="border-radius:10px">
                <i class="fa-solid fa-plus me-1"></i> Nueva venta
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if($venta->anulada)
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="fa-solid fa-ban me-1"></i>
            <strong>Venta anulada</strong> el {{ $venta->anulada_at?->format('d/m/Y h:i A') }}.
            Motivo: {{ $venta->motivo_anulacion }}. Las unidades regresaron al inventario.
        </div>
    @endif

    {{-- Anular --}}
    @unless($venta->anulada)
        <div class="tarjeta border-danger-subtle" x-show="anulando" x-cloak>
            <div class="tarjeta-titulo text-danger"><i class="fa-solid fa-ban me-1"></i> Anular venta</div>
            <p class="small text-muted">
                La venta no se borra: queda marcada como anulada y las unidades vuelven al viaje del que salieron.
                Deja de contar en los totales y en el dashboard.
            </p>
            <form action="{{ route('ventas.anular', $venta) }}" method="POST" class="d-flex flex-wrap gap-2"
                  onsubmit="return confirm('¿Anular la venta {{ $venta->numero }}? Esta acción no se puede deshacer.')">
                @csrf
                @method('PATCH')
                <input type="text" name="motivo" class="form-control" style="max-width: 420px; border-radius:10px"
                       placeholder="Motivo: devolución, error al registrar..." maxlength="255" required>
                <button type="submit" class="btn btn-danger" style="border-radius:10px">Confirmar anulación</button>
            </form>
        </div>
    @endunless

    <div class="row g-4">
        <div class="col-12 col-xl-8">

            <div class="tarjeta">
                <div class="row g-3">
                    <div class="col-6 col-md-3 dato">
                        <small>Cliente</small>
                        <strong>{{ $venta->nombre_cliente }}</strong>
                        @if($venta->cliente?->telefono)
                            <small>Tel. {{ (int) $venta->cliente->telefono }}</small>
                        @endif
                    </div>
                    <div class="col-6 col-md-3 dato">
                        <small>Forma de pago</small>
                        <strong>{{ $venta->forma_pago }}</strong>
                        @if($venta->referencia_pago)
                            <small>Ref. {{ $venta->referencia_pago }}</small>
                        @endif
                        @if($venta->foto_transferencia)
                            <small><a href="#foto-transferencia" style="color:#c4577d">Ver foto del comprobante</a></small>
                        @endif
                    </div>
                    <div class="col-6 col-md-3 dato">
                        <small>Unidades</small>
                        <strong>{{ $venta->detalles->sum('cantidad') }}</strong>
                    </div>
                    <div class="col-6 col-md-3 dato">
                        <small>Registrada por</small>
                        <strong>{{ $venta->usuario->name ?? '—' }}</strong>
                    </div>
                </div>
            </div>

            <div class="tarjeta">
                <div class="tarjeta-titulo"><i class="fa-solid fa-box me-1"></i> Productos</div>

                <div class="table-responsive">
                    <table class="tabla-venta">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">Precio</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-end">Costo</th>
                                <th class="text-end">Utilidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($venta->detalles as $detalle)
                                <tr class="{{ $venta->anulada ? 'anulada-texto' : '' }}">
                                    <td>
                                        <div class="fw-semibold">{{ $detalle->producto->nombre }}</div>
                                        <div class="origen">
                                            {{ $detalle->producto->marca ?: 'Sin marca' }}
                                            @foreach($detalle->lotes as $lote)
                                                @if($lote->compraDetalle?->compra)
                                                    <br>
                                                    <i class="fa-solid fa-plane-departure"></i>
                                                    {{ $lote->cantidad }} de
                                                    <a href="{{ route('compras.show', $lote->compraDetalle->compra) }}">{{ $lote->compraDetalle->compra->nombre }}</a>
                                                    (costo {{ $L($lote->costo_unitario) }})
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $detalle->cantidad }}</td>
                                    <td class="text-end text-nowrap">
                                        {{ $L($detalle->precio_unitario) }}
                                        @if($detalle->precio_sugerido && (float) $detalle->precio_unitario < (float) $detalle->precio_sugerido - 0.004)
                                            <div class="origen">Actual: {{ $L($detalle->precio_sugerido) }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap fw-semibold">{{ $L($detalle->subtotal) }}</td>
                                    <td class="text-end text-nowrap text-muted">{{ $L($detalle->costo_total) }}</td>
                                    <td class="text-end text-nowrap {{ $detalle->utilidad < 0 ? 'text-danger' : 'text-success' }}">
                                        {{ $L($detalle->utilidad) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($venta->foto_transferencia)
                <div class="tarjeta" id="foto-transferencia">
                    <div class="tarjeta-titulo"><i class="fa-solid fa-camera me-1"></i> Comprobante de la transferencia</div>
                    <a href="{{ route('ventas.foto-transferencia', $venta) }}" target="_blank" title="Abrir en tamaño completo">
                        <img src="{{ route('ventas.foto-transferencia', $venta) }}" alt="Comprobante de transferencia"
                             style="max-width:100%; max-height:420px; border-radius:12px; border:1px solid var(--bs-border-color)">
                    </a>
                    <small class="text-muted d-block mt-2">Toca la imagen para verla en tamaño completo.</small>
                </div>
            @endif

            @if($venta->observaciones)
                <div class="tarjeta">
                    <div class="tarjeta-titulo"><i class="fa-solid fa-note-sticky me-1"></i> Observaciones</div>
                    {{ $venta->observaciones }}
                </div>
            @endif
        </div>

        <div class="col-12 col-xl-4">
            <div class="tarjeta">
                <div class="tarjeta-titulo"><i class="fa-solid fa-receipt me-1"></i> Totales</div>
                <div class="fila-total"><span>Subtotal</span><strong>{{ $L($venta->subtotal) }}</strong></div>
                @if((float) $venta->descuento > 0)
                    <div class="fila-total text-danger"><span>Descuento</span><strong>− {{ $L($venta->descuento) }}</strong></div>
                @endif
                <div class="fila-total grande {{ $venta->anulada ? 'anulada-texto' : '' }}">
                    <span>Total</span><span>{{ $L($venta->total) }}</span>
                </div>
                @if($venta->monto_recibido !== null)
                    <div class="fila-total mt-2"><span>Efectivo recibido</span><span>{{ $L($venta->monto_recibido) }}</span></div>
                    <div class="fila-total"><span>Cambio</span><span>{{ $L($venta->cambio) }}</span></div>
                @endif
            </div>

            <div class="tarjeta">
                <div class="tarjeta-titulo"><i class="fa-solid fa-lock me-1"></i> Solo para ti</div>
                <div class="interno">
                    <div class="fila-total"><span>Costo de lo vendido</span><span>{{ $L($venta->costo) }}</span></div>
                    <div class="fila-total">
                        <span>Utilidad</span>
                        <strong class="{{ $venta->utilidad < 0 ? 'text-danger' : 'text-success' }}">{{ $L($venta->utilidad) }}</strong>
                    </div>
                    <div class="fila-total"><span>Margen</span><span>{{ $margen }}</span></div>
                </div>
                <small class="text-muted d-block mt-2">
                    El costo sale de cada viaje: primero se venden las unidades del viaje más antiguo.
                </small>
            </div>
        </div>
    </div>
</div>

@endsection
