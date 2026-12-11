<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\User;
use App\Services\Bitacora;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/*
| Bitácora de actividad: qué hizo cada usuario, cuándo y desde qué dispositivo.
| Solo se consulta: los registros nunca se editan ni se borran desde la app.
*/
class BitacoraController extends Controller
{
    public function index(Request $request)
    {
        $actividades = $this->consulta($request)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(50)
            ->withQueryString();

        $hoy = Actividad::whereDate('created_at', today());

        return view('bitacora.index', [
            'actividades' => $actividades,
            'usuarios' => User::orderBy('name')->get(['id', 'name']),
            'modulos' => Actividad::MODULOS,
            'acciones' => Actividad::ACCIONES,
            'filtros' => $this->filtros($request),
            'resumen' => [
                'hoy' => (clone $hoy)->count(),
                'usuariosHoy' => (clone $hoy)->whereNotNull('user_id')->distinct('user_id')->count('user_id'),
                'fallidosHoy' => (clone $hoy)->where('accion', 'seguridad')->whereNull('user_id')->count(),
                'total' => $actividades->total(),
            ],
        ]);
    }

    /*
     * La bitácora filtrada, en CSV para Excel (punto y coma y tildes correctas).
     */
    public function exportar(Request $request): StreamedResponse
    {
        $consulta = $this->consulta($request)->orderByDesc('created_at')->orderByDesc('id');
        $total = (clone $consulta)->count();

        Bitacora::registrar('descargar', 'Bitácora', "Descargó la bitácora en Excel ({$total} registros)");

        return response()->streamDownload(function () use ($consulta) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF");

            fputcsv($salida, ['Fecha', 'Hora', 'Usuario', 'Acción', 'Módulo', 'Descripción', 'Dispositivo', 'IP'], ';');

            $consulta->chunk(500, function ($actividades) use ($salida) {
                foreach ($actividades as $actividad) {
                    fputcsv($salida, [
                        $actividad->created_at->format('d/m/Y'),
                        $actividad->created_at->format('h:i:s a'),
                        $actividad->usuario ?? 'Sin sesión',
                        $actividad->accion_nombre,
                        $actividad->modulo,
                        $actividad->descripcion,
                        $actividad->dispositivo,
                        $actividad->ip,
                    ], ';');
                }
            });

            fclose($salida);
        }, 'bitacora-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filtros(Request $request): array
    {
        return [
            'usuario' => (string) $request->input('usuario', ''),
            'modulo' => in_array($request->input('modulo'), Actividad::MODULOS, true) ? $request->input('modulo') : '',
            'accion' => array_key_exists((string) $request->input('accion'), Actividad::ACCIONES) ? $request->input('accion') : '',
            'desde' => $request->date('desde')?->format('Y-m-d') ?? '',
            'hasta' => $request->date('hasta')?->format('Y-m-d') ?? '',
            'buscar' => trim((string) $request->input('buscar', '')),
        ];
    }

    private function consulta(Request $request): Builder
    {
        $f = $this->filtros($request);

        return Actividad::query()
            ->when($f['usuario'] === 'sin', fn ($q) => $q->whereNull('user_id'))
            ->when($f['usuario'] !== '' && $f['usuario'] !== 'sin', fn ($q) => $q->where('user_id', (int) $f['usuario']))
            ->when($f['modulo'], fn ($q, $modulo) => $q->where('modulo', $modulo))
            ->when($f['accion'], fn ($q, $accion) => $q->where('accion', $accion))
            ->when($f['desde'], fn ($q, $desde) => $q->whereDate('created_at', '>=', $desde))
            ->when($f['hasta'], fn ($q, $hasta) => $q->whereDate('created_at', '<=', $hasta))
            ->when($f['buscar'], function ($q, $buscar) {
                $q->where(function ($sub) use ($buscar) {
                    $sub->where('descripcion', 'LIKE', "%{$buscar}%")
                        ->orWhere('usuario', 'LIKE', "%{$buscar}%")
                        ->orWhere('ip', 'LIKE', "%{$buscar}%");
                });
            });
    }
}
