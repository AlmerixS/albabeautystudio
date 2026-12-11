<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }} · {{ $periodo['etiqueta'] }}</title>
    <style>
        @page { margin: 28px 32px 40px; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #333;
        }

        .encabezado {
            border-bottom: 2px solid #d3ebdd;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .encabezado table { width: 100%; }

        .marca {
            font-size: 17px;
            font-weight: bold;
            color: #c4577d;
        }

        .titulo {
            font-size: 14px;
            font-weight: bold;
            margin-top: 2px;
        }

        .meta {
            text-align: right;
            color: #777;
            font-size: 9.5px;
            line-height: 1.5;
        }

        h3 {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #555;
            margin: 18px 0 6px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e6e8e7;
        }

        table.datos {
            width: 100%;
            border-collapse: collapse;
        }

        table.datos th {
            background: #f3f6f4;
            color: #666;
            font-size: 9px;
            text-transform: uppercase;
            text-align: left;
            padding: 6px 6px;
        }

        table.datos td {
            padding: 5px 6px;
            border-bottom: 1px solid #eef0ef;
        }

        table.datos tfoot td {
            font-weight: bold;
            border-top: 1.5px solid #d9dcdb;
            border-bottom: 0;
        }

        .num,
        table.datos th.num { text-align: right; white-space: nowrap; }
        .verde { color: #2f8a5f; }
        .rojo { color: #b05450; }
        .gris { color: #999; }

        .cifras {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin: 0 -6px;
        }

        .cifras td {
            width: 20%;
            border-radius: 6px;
            padding: 8px 9px;
            vertical-align: top;
        }

        .cifras .caja-verde { background: #edf7f1; border: 1px solid #d3ebdd; }
        .cifras .caja-roja { background: #fbf0ef; border: 1px solid #f1d9d7; }
        .cifras .caja-neutra { background: #f6f7f6; border: 1px solid #e6e8e7; }

        .cifras small {
            display: block;
            color: #777;
            font-size: 8.5px;
        }

        .cifras strong {
            font-size: 12.5px;
        }

        .pie {
            position: fixed;
            bottom: -22px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8.5px;
            color: #aaa;
        }
    </style>
</head>
<body>

@php
    $L = fn ($v) => 'L. ' . number_format((float) $v, 2);
    $USD = fn ($v) => '$ ' . number_format((float) $v, 2);
    $color = fn ($v) => (float) $v >= 0 ? 'verde' : 'rojo';
    $v = $datos['ventas'];
    $c = $datos['compras'];
    $b = $datos['balance'];
    $inv = $datos['inventario'];
@endphp

<div class="pie">
    Alba Beauty Studio · Reporte interno, no válido como documento fiscal · Generado el {{ now()->format('d/m/Y h:i A') }}
</div>

<div class="encabezado">
    <table>
        <tr>
            <td>
                <div class="marca">ALBA BEAUTY STUDIO</div>
                <div class="titulo">{{ $titulo }}</div>
            </td>
            <td class="meta">
                <strong>Período:</strong> {{ $periodo['etiqueta'] }}<br>
                Generado: {{ now()->format('d/m/Y h:i A') }}<br>
                @if($generadoPor) Por: {{ $generadoPor }} @endif
            </td>
        </tr>
    </table>
</div>

{{-- ============================ RESUMEN ============================ --}}
@if($seccion === 'resumen')
    <table class="cifras">
        <tr>
            <td class="caja-verde"><small>Ingresos por ventas</small><strong class="verde">{{ $L($v['ingresos']) }}</strong></td>
            <td class="caja-roja"><small>Costo de lo vendido</small><strong class="rojo">{{ $L($v['costo']) }}</strong></td>
            <td class="caja-verde"><small>Utilidad ({{ $v['margen'] }} %)</small><strong class="verde">{{ $L($v['utilidad']) }}</strong></td>
            <td class="caja-roja"><small>Invertido en compras</small><strong class="rojo">{{ $L($c['costo']) }}</strong></td>
            <td class="{{ $b['resultado'] >= 0 ? 'caja-verde' : 'caja-roja' }}"><small>Balance del período</small><strong class="{{ $color($b['resultado']) }}">{{ $L($b['resultado']) }}</strong></td>
        </tr>
    </table>

    <table style="width:100%; margin-top: 6px">
        <tr>
            <td style="width:50%; vertical-align:top; padding-right:10px">
                <h3>Ventas</h3>
                <table class="datos">
                    <tr><td>Ventas realizadas</td><td class="num">{{ $v['cantidad'] }}</td></tr>
                    <tr><td>Unidades vendidas</td><td class="num">{{ $v['unidades'] }}</td></tr>
                    <tr><td>Ingresos</td><td class="num verde">{{ $L($v['ingresos']) }}</td></tr>
                    <tr><td>Costo de lo vendido</td><td class="num rojo">{{ $L($v['costo']) }}</td></tr>
                    <tr><td>Utilidad</td><td class="num verde">{{ $L($v['utilidad']) }}</td></tr>
                    <tr><td>Venta promedio</td><td class="num">{{ $L($v['promedio']) }}</td></tr>
                    <tr><td>Descuentos y rebajas</td><td class="num rojo">{{ $L($v['descuentos']) }}</td></tr>
                    <tr><td>Ventas anuladas</td><td class="num">{{ $v['anuladas'] }} ({{ $L($v['anuladas_monto']) }})</td></tr>
                    @foreach($datos['formas_pago'] as $forma)
                        <tr><td>Cobrado en {{ mb_strtolower($forma->nombre) }}</td><td class="num">{{ $L($forma->total) }}</td></tr>
                    @endforeach
                </table>
            </td>
            <td style="width:50%; vertical-align:top; padding-left:10px">
                <h3>Compras</h3>
                <table class="datos">
                    <tr><td>Viajes</td><td class="num">{{ $c['viajes'] }}</td></tr>
                    <tr><td>Unidades compradas</td><td class="num">{{ $c['unidades'] }}</td></tr>
                    <tr><td>Invertido en dólares (con impuesto)</td><td class="num rojo">{{ $USD($c['usd_neto']) }}</td></tr>
                    <tr><td>Costo total en lempiras</td><td class="num rojo">{{ $L($c['costo']) }}</td></tr>
                    <tr><td>Venta esperada</td><td class="num verde">{{ $L($c['venta_esperada']) }}</td></tr>
                </table>

                <h3>Inventario actual</h3>
                <table class="datos">
                    <tr><td>Unidades en existencia</td><td class="num">{{ number_format($inv['unidades']) }}</td></tr>
                    <tr><td>Valor a costo</td><td class="num rojo">{{ $L($inv['costo']) }}</td></tr>
                    <tr><td>Valor a precio sugerido</td><td class="num verde">{{ $L($inv['venta']) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <h3>Ventas por categoría</h3>
    @include('reportes._pdf_categorias')

    <h3>Productos más vendidos</h3>
    @if($datos['top_productos']->isEmpty())
        <p class="gris">Sin ventas en este período.</p>
    @else
        <table class="datos">
            <thead><tr><th>#</th><th>Producto</th><th>Marca</th><th class="num">Unidades</th><th class="num">Vendido</th><th class="num">Utilidad</th></tr></thead>
            <tbody>
                @foreach($datos['top_productos'] as $i => $p)
                    <tr>
                        <td class="gris">{{ $i + 1 }}</td>
                        <td>{{ $p->nombre }}</td>
                        <td>{{ $p->marca }}</td>
                        <td class="num">{{ $p->unidades }}</td>
                        <td class="num">{{ $L($p->ingresos) }}</td>
                        <td class="num {{ $color($p->utilidad) }}">{{ $L($p->utilidad) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endif

{{-- ============================ VENTAS ============================ --}}
@if($seccion === 'ventas')
    <table class="cifras">
        <tr>
            <td class="caja-neutra"><small>Ventas</small><strong>{{ $v['cantidad'] }}</strong></td>
            <td class="caja-verde"><small>Ingresos</small><strong class="verde">{{ $L($v['ingresos']) }}</strong></td>
            <td class="caja-roja"><small>Costo de lo vendido</small><strong class="rojo">{{ $L($v['costo']) }}</strong></td>
            <td class="caja-verde"><small>Utilidad ({{ $v['margen'] }} %)</small><strong class="verde">{{ $L($v['utilidad']) }}</strong></td>
            <td class="caja-roja"><small>Descuentos y rebajas</small><strong class="rojo">{{ $L($v['descuentos']) }}</strong></td>
        </tr>
    </table>

    <h3>Detalle de ventas</h3>
    @if($datos['listado_ventas']->isEmpty())
        <p class="gris">No hay ventas en este período.</p>
    @else
        <table class="datos">
            <thead>
                <tr>
                    <th>Venta</th><th>Fecha</th><th>Cliente</th><th>Productos</th><th>Pago</th>
                    <th class="num">Desc.</th><th class="num">Total</th><th class="num">Costo</th><th class="num">Utilidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datos['listado_ventas'] as $venta)
                    <tr class="{{ $venta->anulada ? 'gris' : '' }}">
                        <td>{{ $venta->numero }}@if($venta->anulada) <span class="rojo">(anulada)</span>@endif</td>
                        <td>{{ $venta->fecha->format('d/m/Y h:i A') }}</td>
                        <td>{{ $venta->nombre_cliente }}</td>
                        <td>{{ $venta->detalles->map(fn ($d) => ($d->producto?->nombre ?? '') . ' ×' . $d->cantidad)->implode(', ') }}</td>
                        <td>{{ $venta->forma_pago }}</td>
                        <td class="num">{{ (float) $venta->descuento > 0 ? $L($venta->descuento) : '—' }}</td>
                        <td class="num">{{ $L($venta->total) }}</td>
                        <td class="num rojo">{{ $venta->anulada ? '—' : $L($venta->costo) }}</td>
                        <td class="num {{ $venta->anulada ? '' : $color($venta->utilidad) }}">{{ $venta->anulada ? '—' : $L($venta->utilidad) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6">Total (sin anuladas)</td>
                    <td class="num">{{ $L($v['ingresos']) }}</td>
                    <td class="num rojo">{{ $L($v['costo']) }}</td>
                    <td class="num {{ $color($v['utilidad']) }}">{{ $L($v['utilidad']) }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <h3>Ventas por categoría</h3>
    @include('reportes._pdf_categorias')
@endif

{{-- ============================ COMPRAS ============================ --}}
@if($seccion === 'compras')
    <table class="cifras">
        <tr>
            <td class="caja-neutra"><small>Viajes</small><strong>{{ $c['viajes'] }}</strong></td>
            <td class="caja-roja"><small>Invertido en dólares</small><strong class="rojo">{{ $USD($c['usd_neto']) }}</strong></td>
            <td class="caja-roja"><small>Costo total en lempiras</small><strong class="rojo">{{ $L($c['costo']) }}</strong></td>
            <td class="caja-verde"><small>Venta esperada</small><strong class="verde">{{ $L($c['venta_esperada']) }}</strong></td>
            <td class="caja-verde"><small>Utilidad esperada</small><strong class="verde">{{ $L($c['utilidad_esperada']) }}</strong></td>
        </tr>
    </table>

    <h3>Viajes de compra</h3>
    @if($datos['viajes']->isEmpty())
        <p class="gris">No hay viajes de compra en este período.</p>
    @else
        <table class="datos">
            <thead>
                <tr>
                    <th>Viaje</th><th>Fecha</th><th>Ciudad</th><th class="num">Dólar</th><th class="num">Unid.</th>
                    <th class="num">Invertido $</th><th class="num">Costo L</th><th class="num">Vendidas</th>
                    <th class="num">Ingresos</th><th class="num">Utilidad</th><th class="num">Recuperado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datos['viajes'] as $viaje)
                    <tr>
                        <td>{{ $viaje->compra->nombre }}</td>
                        <td>{{ $viaje->compra->fecha->format('d/m/Y') }}</td>
                        <td>{{ $viaje->compra->ciudad }}</td>
                        <td class="num">{{ (float) $viaje->compra->tipo_cambio }}</td>
                        <td class="num">{{ $viaje->unidades }}</td>
                        <td class="num">{{ $USD($viaje->usd) }}</td>
                        <td class="num rojo">{{ $L($viaje->costo) }}</td>
                        <td class="num">{{ $viaje->vendidas }} ({{ $viaje->porcentaje_vendido }}%)</td>
                        <td class="num verde">{{ $L($viaje->ingresos) }}</td>
                        <td class="num {{ $color($viaje->utilidad) }}">{{ $L($viaje->utilidad) }}</td>
                        <td class="num">{{ $viaje->recuperado }} %</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="gris" style="margin-top:6px">"Recuperado" compara lo cobrado por las unidades de cada viaje (ventas hasta hoy) con su costo total.</p>
    @endif

    <h3>Compras por categoría</h3>
    @if($datos['categorias_compras']->isEmpty())
        <p class="gris">Sin compras en este período.</p>
    @else
        <table class="datos">
            <thead><tr><th>Categoría</th><th class="num">Unidades</th><th class="num">Dólares</th><th class="num">Costo L</th><th class="num">Venta esperada</th></tr></thead>
            <tbody>
                @foreach($datos['categorias_compras'] as $cat)
                    <tr>
                        <td>{{ $cat->nombre }}</td>
                        <td class="num">{{ $cat->unidades }}</td>
                        <td class="num">{{ $USD($cat->usd) }}</td>
                        <td class="num rojo">{{ $L($cat->costo) }}</td>
                        <td class="num verde">{{ $L($cat->venta_esperada) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endif

</body>
</html>
