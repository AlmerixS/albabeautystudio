<?php

namespace App\Services;

use App\Models\Actividad;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/*
|--------------------------------------------------------------------------
| Bitácora de actividad
|--------------------------------------------------------------------------
| Guarda cada acción de un usuario con fecha, hora, IP y dispositivo.
|
|   Bitacora::registrar('crear', 'Citas', 'Registró una cita para Ana', $cita);
|
| Para ediciones, calcula los cambios ANTES de guardar:
|
|   $cambios = Bitacora::cambios($cita);
|   $cita->save();
|   Bitacora::registrar('editar', 'Citas', '...', $cita, $cambios);
|
| Si una acción que modifica datos no se registra a mano, el middleware
| RegistrarActividad la anota de forma genérica para que nada se escape.
*/
class Bitacora
{
    /*
     * Nombres legibles de los campos que más se usan.
     */
    private const CAMPOS = [
        'fecha_cita' => 'Fecha',
        'hora' => 'Hora',
        'precio' => 'Precio',
        'abono' => 'Abonado',
        'saldo_pendiente' => 'Saldo pendiente',
        'zonas' => 'Zonas',
        'tratamiento' => 'Tratamiento',
        'sesiones_totales' => 'Sesiones totales',
        'numero_sesion' => 'N.º de sesión',
        'cliente_id' => 'Cliente',
        'cliente_manual' => 'Cliente',
        'forma_pago' => 'Forma de pago',
        'estado' => 'Estado',
        'Estado' => 'Estado',
        'nombre' => 'Nombre',
        'apellido' => 'Apellido',
        'telefono' => 'Teléfono',
        'dni' => 'DNI',
        'sexo' => 'Sexo',
        'name' => 'Nombre',
        'email' => 'Correo',
        'username' => 'Usuario',
        'fecha' => 'Fecha',
        'pais' => 'País',
        'ciudad' => 'Ciudad',
        'moneda' => 'Moneda',
        'tipo_cambio' => 'Tipo de cambio',
        'porcentaje_isv_usa' => 'ISV USA (%)',
        'porcentaje_gasto' => 'Gastos (%)',
        'multiplicador_venta' => 'Multiplicador de venta',
        'precio_compra_usd' => 'Precio USD',
        'orden' => 'Orden',
        'observaciones' => 'Observaciones',
        'cantidad' => 'Cantidad',
        'categoria_id' => 'Categoría',
        'icono' => 'Ícono',
        'activo' => 'Activa',
    ];

    /*
     * Campos que nunca se guardan con su valor.
     */
    private const OCULTOS = ['password', 'remember_token'];

    /*
     * Campos técnicos que no aportan nada al leer la bitácora.
     */
    private const IGNORADOS = ['updated_at', 'created_at', 'ultimo_ingreso_at', 'email_verified_at'];

    public static function registrar(
        string $accion,
        string $modulo,
        string $descripcion,
        ?Model $sujeto = null,
        array $cambios = [],
        ?Authenticatable $usuario = null
    ): ?Actividad {
        try {
            $request = request();
            $usuario ??= auth()->user();

            $actividad = Actividad::create([
                'user_id' => $usuario?->getAuthIdentifier(),
                'usuario' => $usuario?->name,
                'accion' => $accion,
                'modulo' => $modulo,
                'descripcion' => mb_substr($descripcion, 0, 500),
                'sujeto_tipo' => $sujeto ? class_basename($sujeto) : null,
                'sujeto_id' => $sujeto?->getKey(),
                'cambios' => $cambios ?: null,
                'ip' => $request?->ip(),
                'navegador' => mb_substr((string) $request?->userAgent(), 0, 255) ?: null,
                'metodo' => $request?->method(),
                'ruta' => mb_substr((string) $request?->path(), 0, 255) ?: null,
            ]);

            // Avisa al middleware que esta petición ya quedó registrada
            $request?->attributes->set('bitacora.registrada', true);

            return $actividad;
        } catch (Throwable $e) {
            // La bitácora nunca debe impedir que la acción del usuario funcione
            report($e);

            return null;
        }
    }

    public static function yaRegistrada(): bool
    {
        return (bool) request()?->attributes->get('bitacora.registrada', false);
    }

    /*
     * Cambios pendientes de guardar en un modelo: ['Campo' => ['antes' => x, 'despues' => y]].
     * Llamar ANTES de save().
     */
    public static function cambios(Model $modelo, array $etiquetas = []): array
    {
        $cambios = [];

        foreach ($modelo->getDirty() as $campo => $nuevo) {
            if (in_array($campo, self::IGNORADOS, true)) {
                continue;
            }

            $anterior = $modelo->getOriginal($campo);
            $nombre = $etiquetas[$campo] ?? self::CAMPOS[$campo] ?? ucfirst(str_replace('_', ' ', $campo));

            if (in_array($campo, self::OCULTOS, true)) {
                $cambios[$nombre] = ['antes' => '••••', 'despues' => '••••'];
                continue;
            }

            $antes = self::texto($anterior);
            $despues = self::texto($modelo->getAttribute($campo));

            if ($antes === $despues) {
                continue; // p. ej. "800" vs "800.00"
            }

            $cambios[$nombre] = ['antes' => $antes, 'despues' => $despues];
        }

        return $cambios;
    }

    /*
     * Dinero con el formato de la app: L. 1,234.50
     */
    public static function lempiras($monto): string
    {
        return 'L. ' . number_format((float) $monto, 2);
    }

    private static function texto($valor): string
    {
        if ($valor === null || $valor === '') {
            return '—';
        }

        if ($valor instanceof CarbonInterface) {
            return $valor->format($valor->format('H:i:s') === '00:00:00' ? 'd/m/Y' : 'd/m/Y h:i a');
        }

        if (is_bool($valor)) {
            return $valor ? 'Sí' : 'No';
        }

        // Horas: "11:00:00" y "11:00" son la misma
        if (is_string($valor) && preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $valor)) {
            return substr($valor, 0, 5);
        }

        if (is_numeric($valor) && str_contains((string) $valor, '.')) {
            return rtrim(rtrim(number_format((float) $valor, 4, '.', ''), '0'), '.');
        }

        if (is_array($valor)) {
            return json_encode($valor, JSON_UNESCAPED_UNICODE);
        }

        return mb_substr((string) $valor, 0, 200);
    }
}
