<?php

namespace App\Http\Controllers;

use App\Services\Bitacora;
use App\Services\ReporteService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/*
| Reportes contables: resumen, ventas y compras de un período,
| con descarga en PDF y Excel (CSV).
*/
class ReporteController extends Controller
{
    private const SECCIONES = [
        'resumen' => 'Resumen',
        'ventas' => 'Ventas',
        'compras' => 'Compras',
    ];

    public function index(Request $request, ReporteService $reportes)
    {
        $periodo = $reportes->periodo($request);
        $seccion = $this->seccion($request);

        return view('reportes.index', [
            'periodo' => $periodo,
            'seccion' => $seccion,
            'secciones' => self::SECCIONES,
            'periodos' => ReporteService::PERIODOS,
            'datos' => $reportes->generar($periodo['desde'], $periodo['hasta']),
        ]);
    }

    public function pdf(Request $request, ReporteService $reportes)
    {
        $periodo = $reportes->periodo($request);
        $seccion = $this->seccion($request);

        $pdf = Pdf::loadView('reportes.pdf', [
            'periodo' => $periodo,
            'seccion' => $seccion,
            'titulo' => $seccion === 'resumen' ? 'Resumen contable' : 'Reporte de ' . mb_strtolower(self::SECCIONES[$seccion]),
            'datos' => $reportes->generar($periodo['desde'], $periodo['hasta']),
            'generadoPor' => $request->user()?->name,
        ])->setPaper('letter', $seccion === 'resumen' ? 'portrait' : 'landscape');

        Bitacora::registrar('descargar', 'Reportes', 'Generó el PDF «' . self::SECCIONES[$seccion] . '» del período ' . $this->textoPeriodo($periodo));

        return $pdf->stream($this->nombreArchivo($seccion, $periodo, 'pdf'));
    }

    /*
     * Excel: archivo CSV separado por punto y coma (así lo abre Excel en español).
     */
    public function excel(Request $request, ReporteService $reportes): StreamedResponse
    {
        $periodo = $reportes->periodo($request);
        $seccion = $this->seccion($request);
        $datos = $reportes->generar($periodo['desde'], $periodo['hasta']);

        $filas = match ($seccion) {
            'ventas' => $this->filasVentas($datos),
            'compras' => $this->filasCompras($datos),
            default => $this->filasResumen($datos, $periodo),
        };

        Bitacora::registrar('descargar', 'Reportes', 'Descargó en Excel «' . self::SECCIONES[$seccion] . '» del período ' . $this->textoPeriodo($periodo));

        return response()->streamDownload(function () use ($filas) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // BOM: Excel reconoce las tildes

            foreach ($filas as $fila) {
                fputcsv($salida, $fila, ';');
            }

            fclose($salida);
        }, $this->nombreArchivo($seccion, $periodo, 'csv'), [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filasResumen(array $d, array $periodo): array
    {
        $v = $d['ventas'];
        $c = $d['compras'];

        return [
            ['Alba Beauty Studio · Resumen contable'],
            ['Período', $periodo['etiqueta']],
            [],
            ['VENTAS'],
            ['Ventas realizadas', $v['cantidad']],
            ['Unidades vendidas', $v['unidades']],
            ['Ingresos (L)', $this->n($v['ingresos'])],
            ['Costo de lo vendido (L)', $this->n($v['costo'])],
            ['Utilidad (L)', $this->n($v['utilidad'])],
            ['Margen (%)', $this->n($v['margen'], 1)],
            ['Venta promedio (L)', $this->n($v['promedio'])],
            ['Descuentos y rebajas (L)', $this->n($v['descuentos'])],
            ['Ventas anuladas', $v['anuladas'], $this->n($v['anuladas_monto'])],
            [],
            ['COMPRAS'],
            ['Viajes', $c['viajes']],
            ['Unidades compradas', $c['unidades']],
            ['Inversión en USD sin impuesto ($)', $this->n($c['usd'])],
            ['Inversión en USD con impuesto ($)', $this->n($c['usd_neto'])],
            ['Costo total con gastos (L)', $this->n($c['costo'])],
            ['Venta esperada (L)', $this->n($c['venta_esperada'])],
            [],
            ['BALANCE DEL PERÍODO'],
            ['Entradas por ventas (L)', $this->n($d['balance']['ingresos'])],
            ['Salidas por compras (L)', $this->n($d['balance']['egresos'])],
            ['Resultado (L)', $this->n($d['balance']['resultado'])],
            [],
            ['INVENTARIO ACTUAL'],
            ['Unidades en existencia', $d['inventario']['unidades']],
            ['Valor a costo (L)', $this->n($d['inventario']['costo'])],
            ['Valor a precio sugerido (L)', $this->n($d['inventario']['venta'])],
        ];
    }

    private function filasVentas(array $d): array
    {
        $filas = [['Venta', 'Fecha', 'Hora', 'Cliente', 'Productos', 'Unidades', 'Forma de pago', 'Subtotal', 'Descuento', 'Total', 'Costo', 'Utilidad', 'Estado']];

        foreach ($d['listado_ventas'] as $venta) {
            $filas[] = [
                $venta->numero,
                $venta->fecha->format('d/m/Y'),
                $venta->fecha->format('h:i A'),
                $venta->nombre_cliente,
                $venta->detalles->map(fn ($x) => ($x->producto?->nombre ?? '') . ' x' . $x->cantidad)->implode(', '),
                $venta->detalles->sum('cantidad'),
                $venta->forma_pago,
                $this->n($venta->subtotal),
                $this->n($venta->descuento),
                $this->n($venta->total),
                $this->n($venta->costo),
                $venta->anulada ? '' : $this->n($venta->utilidad),
                ucfirst($venta->estado),
            ];
        }

        return $filas;
    }

    private function filasCompras(array $d): array
    {
        $filas = [['Viaje', 'Fecha', 'Ciudad', 'Dólar', 'Productos', 'Unidades', 'Inversión $', 'Costo total L', 'Venta esperada L', 'Vendidas', 'Existencia', 'Ingresos L', 'Utilidad L', 'Recuperado %']];

        foreach ($d['viajes'] as $v) {
            $filas[] = [
                $v->compra->nombre,
                $v->compra->fecha->format('d/m/Y'),
                $v->compra->ciudad,
                $this->n($v->compra->tipo_cambio, 4),
                $v->productos,
                $v->unidades,
                $this->n($v->usd),
                $this->n($v->costo),
                $this->n($v->venta_esperada),
                $v->vendidas,
                $v->existencia,
                $this->n($v->ingresos),
                $this->n($v->utilidad),
                $v->recuperado,
            ];
        }

        return $filas;
    }

    /*
     * Número con coma decimal, como lo espera Excel en español.
     */
    private function n($valor, int $decimales = 2): string
    {
        return number_format((float) $valor, $decimales, ',', '');
    }

    private function seccion(Request $request): string
    {
        return array_key_exists($request->query('seccion'), self::SECCIONES)
            ? $request->query('seccion')
            : 'resumen';
    }

    private function nombreArchivo(string $seccion, array $periodo, string $extension): string
    {
        return "reporte-{$seccion}-{$periodo['desde']->format('Y-m-d')}-al-{$periodo['hasta']->format('Y-m-d')}.{$extension}";
    }

    private function textoPeriodo(array $periodo): string
    {
        return $periodo['desde']->format('d/m/Y') . ' al ' . $periodo['hasta']->format('d/m/Y');
    }
}
