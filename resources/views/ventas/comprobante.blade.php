<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante venta {{ $venta->numero }}</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            background: #f5f5f5;
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
            font-size: 14px;
        }

        .contenedor {
            max-width: 680px;
            margin: 0 auto;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-imprimir { background: #d96b91; color: white; }
        .btn-cerrar { background: #e0e0e0; color: #333; }

        .comprobante {
            background: white;
            border-radius: 14px;
            padding: 34px 38px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .06);
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #f0dce3;
            padding-bottom: 18px;
            margin-bottom: 18px;
        }

        .marca {
            font-size: 22px;
            font-weight: 800;
            color: #c4577d;
            letter-spacing: .5px;
        }

        .marca-sub {
            color: #888;
            font-size: 12px;
            margin-top: 3px;
        }

        .numero {
            text-align: right;
        }

        .numero .titulo {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .numero .valor {
            font-size: 22px;
            font-weight: 800;
        }

        .datos {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px 24px;
            margin-bottom: 20px;
        }

        .datos small {
            display: block;
            color: #999;
            font-size: 11px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            border-bottom: 1px solid #eee;
            padding: 8px 6px;
        }

        td {
            padding: 10px 6px;
            border-bottom: 1px solid #f3f3f3;
            vertical-align: top;
        }

        .der { text-align: right; white-space: nowrap; }
        .centro { text-align: center; }

        .marca-producto {
            color: #999;
            font-size: 12px;
        }

        .totales {
            margin-left: auto;
            width: 280px;
            margin-top: 16px;
        }

        .totales div {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
        }

        .totales .total {
            border-top: 2px solid #f0dce3;
            margin-top: 6px;
            padding-top: 10px;
            font-size: 20px;
            font-weight: 800;
            color: #c4577d;
        }

        .pie {
            margin-top: 28px;
            text-align: center;
            color: #888;
            font-size: 12px;
            border-top: 1px dashed #ddd;
            padding-top: 16px;
        }

        .gracias {
            font-size: 15px;
            color: #c4577d;
            font-weight: bold;
            margin-bottom: 6px;
        }

        @media print {
            body { background: white; padding: 0; }
            .acciones { display: none; }
            .comprobante { box-shadow: none; border-radius: 0; padding: 10px; }
        }
    </style>
</head>
<body>

@php
    $L = fn ($v) => 'L. ' . number_format((float) $v, 2);
@endphp

<div class="contenedor">

    <div class="acciones">
        <button type="button" class="btn btn-imprimir" onclick="window.print()">🖨️ Imprimir</button>
        <button type="button" class="btn btn-cerrar" onclick="window.close()">✕ Cerrar</button>
    </div>

    <div class="comprobante">

        <div class="encabezado">
            <div>
                <div class="marca">ALBA BEAUTY STUDIO</div>
                <div class="marca-sub">Comprobante de venta</div>
            </div>
            <div class="numero">
                <div class="titulo">Venta</div>
                <div class="valor">{{ $venta->numero }}</div>
            </div>
        </div>

        <div class="datos">
            <div>
                <small>Cliente</small>
                {{ $venta->nombre_cliente }}
            </div>
            <div>
                <small>Fecha</small>
                {{ $venta->fecha->format('d/m/Y h:i A') }}
            </div>
            <div>
                <small>Forma de pago</small>
                {{ $venta->forma_pago }}
                @if($venta->referencia_pago) · Ref. {{ $venta->referencia_pago }} @endif
            </div>
            <div>
                <small>Atendió</small>
                {{ $venta->usuario->name ?? 'Alba Beauty Studio' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th class="centro">Cant.</th>
                    <th class="der">Precio</th>
                    <th class="der">Importe</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->detalles as $detalle)
                    <tr>
                        <td>
                            {{ $detalle->producto->nombre }}
                            @if($detalle->producto->marca)
                                <div class="marca-producto">{{ $detalle->producto->marca }}</div>
                            @endif
                        </td>
                        <td class="centro">{{ $detalle->cantidad }}</td>
                        <td class="der">{{ $L($detalle->precio_unitario) }}</td>
                        <td class="der">{{ $L($detalle->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totales">
            <div><span>Subtotal</span><span>{{ $L($venta->subtotal) }}</span></div>
            @if((float) $venta->descuento > 0)
                <div><span>Descuento</span><span>− {{ $L($venta->descuento) }}</span></div>
            @endif
            <div class="total"><span>Total</span><span>{{ $L($venta->total) }}</span></div>
            @if($venta->monto_recibido !== null)
                <div><span>Efectivo recibido</span><span>{{ $L($venta->monto_recibido) }}</span></div>
                <div><span>Cambio</span><span>{{ $L($venta->cambio) }}</span></div>
            @endif
        </div>

        @if($venta->observaciones)
            <p style="margin-top:18px; color:#666"><strong>Nota:</strong> {{ $venta->observaciones }}</p>
        @endif

        <div class="pie">
            <div class="gracias">¡Gracias por su compra! 💗</div>
            Comprobante interno de venta · no válido como factura fiscal.
        </div>
    </div>
</div>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 500);
    });
</script>

</body>
</html>
