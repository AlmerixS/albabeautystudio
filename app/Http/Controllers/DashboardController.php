<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cita;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | TARJETAS
        |--------------------------------------------------------------------------
        */

        // Total de clientes registrados
        $totalClientes = Cliente::count();

        // Citas para hoy
        $citasHoy = Cita::whereDate('fecha_cita', $hoy)
            ->count();

        // Ventas del mes actual
        $ventasMes = Venta::completadas()->whereMonth('fecha', $hoy->month)
            ->whereYear('fecha', $hoy->year)
            ->sum('total');

        // Cantidad de ventas realizadas este mes
        $cantidadVentasMes = Venta::completadas()->whereMonth('fecha', $hoy->month)
            ->whereYear('fecha', $hoy->year)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | VENTAS POR MES
        |--------------------------------------------------------------------------
        */

        $ventasPorMes = Venta::select(
                DB::raw('MONTH(fecha) as mes'),
                DB::raw('SUM(total) as total')
            )
            ->where('estado', 'completada')
            ->whereYear('fecha', $hoy->year)
            ->groupBy(DB::raw('MONTH(fecha)'))
            ->orderBy('mes')
            ->get();

        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];

        $labelsVentas = [];
        $datosVentas = [];

        foreach ($ventasPorMes as $venta) {

            $labelsVentas[] =
                $meses[(int) $venta->mes];

            $datosVentas[] =
                round((float) $venta->total, 2);
        }


        /*
        |--------------------------------------------------------------------------
        | CITAS PARA EL CALENDARIO
        |--------------------------------------------------------------------------
        */

        $citas = Cita::with('cliente')
            ->orderBy('fecha_cita')
            ->orderBy('hora')
            ->get();

        $eventosCitas = $citas->map(function ($cita) {

            // Nombre del cliente
            if ($cita->cliente) {

                $nombreCliente =
                    trim(
                        $cita->cliente->nombre . ' ' .
                        $cita->cliente->apellido
                    );

            } else {

                $nombreCliente =
                    $cita->cliente_manual ??
                    'Cliente sin nombre';

            }

            return [
                'id' => $cita->id,

                'title' =>
                    $nombreCliente .
                    ($cita->tratamiento
                        ? ' - ' . $cita->tratamiento
                        : ''),

                'start' =>
                    $cita->fecha_cita->format('Y-m-d')
                    . 'T' .
                    $cita->hora,

                'url' =>
                    route('citas.show', $cita->id),

                'extendedProps' => [
                    'cliente' =>
                        $nombreCliente,

                    'hora' =>
                        Carbon::parse($cita->hora)
                            ->format('h:i A'),

                    'estado' =>
                        $cita->estado,

                    'tratamiento' =>
                        $cita->tratamiento,

                    'zonas' =>
                        $cita->zonas,
                ],
            ];
        });


        return view('dashboard', compact(
            'totalClientes',
            'citasHoy',
            'ventasMes',
            'cantidadVentasMes',
            'labelsVentas',
            'datosVentas',
            'eventosCitas'
        ));
    }
}