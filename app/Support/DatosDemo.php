<?php

namespace App\Support;

use App\Models\Actividad;
use App\Models\Categoria;
use App\Models\Cita;
use App\Models\CitaPago;
use App\Models\Cliente;
use App\Models\Compra;
use App\Models\InicioSesion;
use App\Models\ParametroCompra;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use App\Services\CalculadoraCompraService;
use App\Services\VentaService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/*
|--------------------------------------------------------------------------
| Datos de demostración
|--------------------------------------------------------------------------
| Llena la app con datos inventados para verla funcionando:
|
|   php artisan demo:cargar    → crea clientas, citas, abonos, viajes,
|                                 ventas, usuarios, ingresos y bitácora
|   php artisan demo:quitar    → borra solo lo que creó demo:cargar
|
| Las ventas pasan por VentaService (inventario FIFO y costos reales) y los
| productos por CalculadoraCompraService (misma fórmula del Excel).
| Todo lo creado se anota en storage/app/private/datos-demo.json para
| poder quitarlo después sin tocar los datos reales.
*/
class DatosDemo
{
    private const ARCHIVO = 'datos-demo.json';

    private array $creado = [
        'usuarios' => [], 'clientes' => [], 'citas' => [], 'compras' => [],
        'productos' => [], 'ventas' => [], 'actividades' => [], 'ingresos' => [],
    ];

    private array $usuarios = [];

    private const NOMBRES = [
        'María José', 'Ana Lucía', 'Fernanda', 'Gabriela', 'Valeria', 'Andrea', 'Paola',
        'Carolina', 'Sofía', 'Lucía', 'Melissa', 'Karen', 'Alejandra', 'Jennifer', 'Nicole',
        'Diana', 'Rocío', 'Mariela', 'Gloria', 'Silvia', 'Patricia', 'Claudia', 'Jessica',
        'Wendy', 'Tatiana', 'Ivonne', 'Lourdes', 'Merary',
    ];

    private const APELLIDOS = [
        'Reyes', 'Martínez', 'López', 'Hernández', 'Flores', 'Castillo', 'Mejía', 'Zelaya',
        'Banegas', 'Ordóñez', 'Aguilar', 'Romero', 'Sierra', 'Paz', 'Turcios', 'Fúnez',
        'Rivera', 'Cáceres', 'Discua', 'Murillo',
    ];

    /* [zonas, precio] */
    private const SERVICIOS = [
        ['Axilas', 450], ['Bozo', 300], ['Media pierna', 900], ['Piernas completas', 1500],
        ['Bikini', 700], ['Rostro completo', 800], ['Brazos', 1000], ['Espalda', 1200],
        ['Limpieza facial profunda', 650], ['Hidrafacial', 1400], ['Axilas y bozo', 650],
        ['Piernas y bikini', 1900],
    ];

    /* [nombre, sesiones totales, precio por sesión] */
    private const TRATAMIENTOS = [
        ['Depilación láser axilas', 6, 450],
        ['Depilación láser piernas', 8, 1300],
        ['Despigmentación facial', 4, 950],
        ['Reducción de medidas', 10, 600],
    ];

    /* [nombre, marca, precio USD, cantidad mínima, cantidad máxima] por categoría */
    private const CATALOGO = [
        'Skin Care' => [
            ['JABON CERAVE VERDE CLARO', 'CeraVe', 9.98, 6, 12],
            ['Limpiador hidratante CeraVe 16 oz', 'CeraVe', 14.99, 4, 10],
            ['Crema hidratante CeraVe 19 oz', 'CeraVe', 17.49, 4, 8],
            ['Protector solar Anthelios SPF 50', 'La Roche-Posay', 33.99, 3, 6],
            ['Sérum niacinamida 10%', 'The Ordinary', 6.50, 6, 12],
            ['Ácido hialurónico 2% + B5', 'The Ordinary', 8.90, 6, 12],
            ['Agua micelar 400 ml', 'Garnier', 7.99, 6, 10],
            ['Gel Hydro Boost', 'Neutrogena', 19.97, 3, 6],
            ['Mascarilla de arcilla', 'Aztec Secret', 12.95, 3, 6],
            ['Bálsamo reparador', 'Aquaphor', 5.49, 6, 12],
            ['Crema corporal Daily Moisturizing', 'Aveeno', 9.47, 4, 8],
        ],
        'Medicamentos' => [
            ['METAMUSIL', 'Metamucil', 21.49, 2, 4],
            ['Ibuprofeno 200 mg (100 tabletas)', 'Advil', 12.99, 4, 10],
            ['Acetaminofén extra fuerte (100)', 'Tylenol', 13.49, 4, 8],
            ['Multivitamínico mujer', 'Centrum', 16.99, 3, 8],
            ['Colágeno en polvo', 'Vital Proteins', 27.99, 2, 6],
            ['Biotina 10,000 mcg', 'Natrol', 9.99, 4, 10],
            ['Melatonina 5 mg', 'Natrol', 7.49, 4, 10],
            ['Omega 3', 'Nature Made', 14.99, 3, 6],
            ['Antialérgico 24 h', 'Zyrtec', 21.99, 2, 6],
        ],
        'Ropa' => [
            ['CAMISETA VARIADA DISNEY', 'Disney', 7.98, 4, 10],
            ['Leggings deportivos', 'Old Navy', 14.99, 3, 8],
            ['Pijama de satén', 'Victoria\'s Secret', 19.99, 2, 6],
            ['Jeans 721 tiro alto', 'Levi\'s', 39.99, 2, 4],
            ['Vestido casual floral', 'Shein', 24.99, 2, 5],
            ['Sudadera con capucha', 'Champion', 29.99, 2, 5],
            ['Calcetines (paquete de 6)', 'Hanes', 9.99, 3, 8],
            ['Camiseta básica', 'Gap', 12.99, 3, 8],
        ],
        'Zapatos' => [
            ['Tenis Revolution 6', 'Nike', 59.99, 1, 3],
            ['Sandalias Classic', 'Crocs', 34.99, 2, 4],
            ['Tenis Go Walk', 'Skechers', 49.99, 1, 3],
            ['Tacones de vestir', 'Steve Madden', 69.99, 1, 2],
            ['Flats de tela', 'Target', 19.99, 2, 4],
            ['Pantuflas de felpa', 'Old Navy', 12.99, 2, 5],
        ],
        'Carteras' => [
            ['TERMOS DE AGUA', 'Stanley', 6.49, 3, 6],
            ['CARTERA TOMMY GRANDE NEGRA', 'Tommy Hilfiger', 54.99, 1, 3],
            ['Cartera Jet Set', 'Michael Kors', 89.99, 1, 2],
            ['Bolso cruzado', 'Guess', 59.99, 1, 3],
            ['Billetera de cuero', 'Coach', 49.99, 1, 3],
            ['Mochila mediana', 'Calvin Klein', 69.99, 1, 2],
            ['Neceser de viaje', 'Target', 14.99, 2, 5],
        ],
    ];

    private const NAVEGADORES = [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
        'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Mobile/15E148 Safari/604.1',
        'Mozilla/5.0 (Linux; Android 14; SM-A546E) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36',
    ];

    public function __construct(
        private CalculadoraCompraService $calculadora,
        private VentaService $ventas,
    ) {
    }

    public static function cargados(): bool
    {
        return Storage::disk('local')->exists(self::ARCHIVO);
    }

    /*
    |----------------------------------------------------------------------
    | Cargar
    |----------------------------------------------------------------------
    */
    public function cargar(callable $aviso): array
    {
        if (self::cargados()) {
            throw new RuntimeException('Los datos de demostración ya están cargados. Usa demo:quitar primero.');
        }

        mt_srand(2026);

        try {
            $aviso('Usuarios de demostración…');
            $this->crearUsuarios();

            $aviso('Clientas…');
            $clientes = $this->crearClientes();

            $aviso('Citas y abonos…');
            $this->crearCitas($clientes);

            // Las ventas se hacen en orden: primero las que solo pueden salir de los
            // viajes que ya existían, luego se crea el viaje de noviembre y siguen.
            $aviso('Viaje de compra de octubre…');
            $this->crearViaje('Compras octubre 2026', '2026-10-12', 'Miami', 0.65);

            $aviso('Ventas de octubre y noviembre…');
            $this->crearVentas($clientes, Carbon::parse('2026-10-15'), Carbon::parse('2026-11-19'), 26);

            $aviso('Viaje de compra de noviembre…');
            $this->crearViaje('Compras noviembre 2026', '2026-11-20', 'Houston', 0.6, true);

            $aviso('Ventas de noviembre y diciembre…');
            $this->crearVentas($clientes, Carbon::parse('2026-11-22'), now(), 30);

            $aviso('Ingresos de los usuarios…');
            $this->crearIngresos();
        } finally {
            Storage::disk('local')->put(self::ARCHIVO, json_encode($this->creado, JSON_PRETTY_PRINT));
        }

        return array_map('count', $this->creado);
    }

    private function crearUsuarios(): void
    {
        $existentes = User::orderBy('id')->get()->all();

        foreach ([['Daniela Cruz', 'daniela'], ['Karla Mejía', 'karla']] as [$nombre, $usuario]) {
            $u = User::forceCreate([
                'name' => $nombre,
                'username' => $usuario . '.demo',
                'email' => $usuario . '@demo.albabeauty.test',
                'password' => Str::random(40), // nadie conoce esta contraseña; se puede cambiar en Usuarios
                'email_verified_at' => now(),
            ]);
            $this->creado['usuarios'][] = $u->id;
            $this->usuarios[] = $u;
        }

        // También el dueño de la app aparece haciendo cosas
        $this->usuarios = array_merge($existentes, $this->usuarios);
    }

    private function crearClientes(): array
    {
        $clientes = [];

        for ($i = 0; $i < 28; $i++) {
            $nombre = self::NOMBRES[$i];
            $apellido = self::APELLIDOS[mt_rand(0, count(self::APELLIDOS) - 1)];

            $cliente = Cliente::forceCreate([
                'dni' => mt_rand(0, 2) ? '0801' . mt_rand(1985, 2004) . str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT) : null,
                'nombre' => $nombre,
                'apellido' => $apellido,
                // Números claramente ficticios (504 0000 00xx)
                'telefono' => '504000000' . str_pad((string) ($i + 10), 2, '0', STR_PAD_LEFT),
                'sexo' => 'femenino',
                'Estado' => $i >= 25 ? 'Deshabilitado' : 'Activo',
                'created_at' => Carbon::parse('2026-07-01')->addDays($i * 4),
                'updated_at' => now(),
            ]);

            $this->creado['clientes'][] = $cliente->id;
            $clientes[] = $cliente;

            $this->bitacora('crear', 'Clientes', "Registró a la clienta {$cliente->nombre} {$cliente->apellido}", $cliente, $cliente->created_at->copy()->setTime(mt_rand(9, 17), mt_rand(0, 59)));
        }

        return $clientes;
    }

    private function crearCitas(array $clientes): void
    {
        $activas = array_values(array_filter($clientes, fn ($c) => $c->Estado === 'Activo'));
        $ahora = now();
        $inicio = Carbon::parse('2026-08-15');
        $fin = $ahora->copy()->addDays(21);

        // Tratamientos por sesiones: algunas clientas tienen su serie completa
        foreach (array_slice($activas, 0, 5) as $indice => $cliente) {
            [$nombre, $sesiones, $precio] = self::TRATAMIENTOS[$indice % count(self::TRATAMIENTOS)];
            $fecha = $inicio->copy()->addDays(mt_rand(0, 20));

            for ($n = 1; $n <= $sesiones; $n++) {
                if ($fecha->gt($fin)) {
                    break;
                }

                $this->crearCita($cliente, $nombre, $precio, $fecha->copy()->setTimeFromTimeString($this->horaAlAzar()), $ahora, $nombre, $sesiones, $n);
                $fecha->addDays(mt_rand(21, 30));
            }
        }

        // Citas sueltas
        $dias = $inicio->diffInDays($fin);

        for ($i = 0; $i < 95; $i++) {
            $cliente = mt_rand(0, 9) ? $activas[mt_rand(0, count($activas) - 1)] : null;
            [$zonas, $precio] = self::SERVICIOS[mt_rand(0, count(self::SERVICIOS) - 1)];
            $fecha = $inicio->copy()->addDays(mt_rand(0, (int) $dias))->setTimeFromTimeString($this->horaAlAzar());

            // No se trabaja domingo
            if ($fecha->isSunday()) {
                $fecha->addDay();
            }

            $this->crearCita($cliente, $zonas, $precio, $fecha, $ahora);
        }

        // Tres citas para hoy
        foreach (['09:00', '11:30', '15:00'] as $hora) {
            [$zonas, $precio] = self::SERVICIOS[mt_rand(0, count(self::SERVICIOS) - 1)];
            $this->crearCita($activas[mt_rand(0, count($activas) - 1)], $zonas, $precio, $ahora->copy()->setTimeFromTimeString($hora), $ahora);
        }
    }

    private function crearCita(?Cliente $cliente, string $zonas, float $precio, Carbon $fecha, Carbon $ahora, ?string $tratamiento = null, ?int $sesiones = null, ?int $numero = null): void
    {
        $pasada = $fecha->lt($ahora);
        $azar = mt_rand(1, 100);

        if ($pasada) {
            $estado = $azar <= 12 ? 'Cancelada' : ($azar <= 22 ? 'Pendiente' : 'Pagada');
        } else {
            $estado = $azar <= 6 ? 'Cancelada' : ($azar <= 18 ? 'Pagada' : 'Pendiente');
        }

        // Cuánto se abonó
        $abono = match ($estado) {
            'Pagada' => $precio,
            'Pendiente' => mt_rand(0, 1) ? round($precio * [0.2, 0.3, 0.5][mt_rand(0, 2)] / 50) * 50 : 0,
            default => mt_rand(0, 3) ? 0 : 100,
        };

        $registrada = $fecha->copy()->subDays(mt_rand(2, 15))->setTime(mt_rand(8, 18), mt_rand(0, 59));

        $cita = Cita::forceCreate([
            'cliente_id' => $cliente?->id,
            'cliente_manual' => $cliente ? null : self::NOMBRES[mt_rand(0, count(self::NOMBRES) - 1)] . ' ' . self::APELLIDOS[mt_rand(0, count(self::APELLIDOS) - 1)],
            'zonas' => $zonas,
            'tratamiento' => $tratamiento,
            'sesiones_totales' => $sesiones,
            'numero_sesion' => $numero,
            'precio' => $precio,
            'abono' => $abono,
            'forma_pago' => $abono > 0 ? (mt_rand(0, 2) ? 'Efectivo' : 'Transferencia') : null,
            'saldo_pendiente' => $estado === 'Pagada' ? 0 : $precio - $abono,
            'hora' => $fecha->format('H:i:s'),
            'fecha_cita' => $fecha->toDateString(),
            'estado' => $estado,
            'created_at' => $registrada,
            'updated_at' => $registrada,
        ]);

        $this->creado['citas'][] = $cita->id;
        $cita->setRelation('cliente', $cliente);

        $this->bitacora('crear', 'Citas', "Registró una cita para {$cita->nombre_cliente} el {$cita->fecha_legible}", $cita, $registrada);

        // Abonos: uno al agendar y, si quedó pagada, el resto el día de la cita
        if ($abono > 0) {
            $primero = $estado === 'Pagada' && mt_rand(0, 1) ? round($precio * 0.3 / 50) * 50 : $abono;
            $primero = max(50, min($primero, $abono));

            $this->crearPago($cita, $primero, $registrada, 'Abono al agendar la cita.');

            if ($abono - $primero > 0) {
                $this->crearPago($cita, $abono - $primero, $fecha->copy()->addMinutes(mt_rand(30, 90)), 'Pago del saldo el día de la cita.');
            }
        }

        if ($estado === 'Cancelada') {
            $this->bitacora('cancelar', 'Citas', "Canceló la cita de {$cita->nombre_cliente} del {$cita->fecha_legible}", $cita, $fecha->copy()->subHours(mt_rand(3, 48)));
        }
    }

    private function crearPago(Cita $cita, float $monto, Carbon $cuando, string $nota): void
    {
        $forma = mt_rand(0, 2) ? 'Efectivo' : 'Transferencia';

        CitaPago::forceCreate([
            'cita_id' => $cita->id,
            'monto' => $monto,
            'forma_pago' => $forma,
            'fecha_pago' => $cuando,
            'observaciones' => $nota,
            'created_at' => $cuando,
            'updated_at' => $cuando,
        ]);

        $this->bitacora('pago', 'Citas', 'Registró un abono de L. ' . number_format($monto, 2) . " ({$forma}) a la cita de {$cita->nombre_cliente}", $cita, $cuando);
    }

    private function crearViaje(string $nombre, string $fecha, string $ciudad, float $proporcion, bool $variarPrecios = false): void
    {
        $parametros = ParametroCompra::actual();
        $categorias = Categoria::pluck('id', 'nombre');
        $dia = Carbon::parse($fecha);

        $compra = Compra::create([
            'nombre' => $nombre,
            'fecha' => $fecha,
            'pais' => 'Estados Unidos',
            'ciudad' => $ciudad,
            'moneda' => 'USD',
            'tipo_cambio' => $parametros->tipo_cambio,
            'porcentaje_isv_usa' => $parametros->porcentaje_isv_usa,
            'porcentaje_gasto' => $parametros->porcentaje_gasto,
            'multiplicador_venta' => $parametros->multiplicador_venta,
            'observaciones' => 'Viaje de demostración.',
            'estado' => 'abierta',
        ]);
        $compra->forceFill(['created_at' => $dia, 'updated_at' => $dia])->saveQuietly();
        $this->creado['compras'][] = $compra->id;

        $this->bitacora('crear', 'Viajes de compra', "Creó el viaje de compra «{$nombre}» del {$dia->format('d/m/Y')}", $compra, $dia->copy()->setTime(20, 15));

        $agregados = 0;

        foreach (self::CATALOGO as $categoria => $productos) {
            foreach ($productos as [$producto, $marca, $usd, $min, $max]) {
                if (mt_rand(1, 100) > $proporcion * 100) {
                    continue;
                }

                $modelo = Producto::where('nombre_normalizado', Producto::normalizarNombre($producto))->first();

                if (! $modelo) {
                    $modelo = Producto::create([
                        'nombre' => $producto,
                        'nombre_normalizado' => Producto::normalizarNombre($producto),
                        'marca' => $marca,
                        'categoria_id' => $categorias[$categoria] ?? null,
                        'activo' => true,
                    ]);
                    $this->creado['productos'][] = $modelo->id;
                }

                // En el segundo viaje algunos precios cambian: así se ve el "precio actual"
                $precio = $variarPrecios ? round($usd * [0.95, 1, 1.05, 1.1][mt_rand(0, 3)], 2) : $usd;

                $this->calculadora->registrarDetalle($compra, $modelo, mt_rand($min, $max), $precio);
                $agregados++;
            }
        }

        $this->bitacora('crear', 'Viajes de compra', "Agregó {$agregados} producto(s) al viaje «{$nombre}»", $compra, $dia->copy()->addDay()->setTime(10, 40));
    }

    private function crearVentas(array $clientes, Carbon $desde, Carbon $hasta, int $cantidad): void
    {
        $dias = max(1, $desde->diffInDays($hasta));
        $fechas = [];

        for ($i = 0; $i < $cantidad; $i++) {
            $fechas[] = $desde->copy()->addDays(mt_rand(0, (int) $dias))->setTime(mt_rand(9, 18), mt_rand(0, 59));
        }

        sort($fechas);

        foreach ($fechas as $fecha) {
            if ($fecha->gt(now())) {
                $fecha = now()->subMinutes(mt_rand(10, 120));
            }

            $conStock = DB::table('compra_detalles')
                ->where('existencia', '>', 0)
                ->groupBy('producto_id')
                ->pluck('producto_id')
                ->shuffle()
                ->take(mt_rand(1, 3));

            if ($conStock->isEmpty()) {
                return;
            }

            $lineas = [];
            $subtotal = 0;

            foreach ($conStock as $productoId) {
                $producto = Producto::find($productoId);
                $disponible = (int) DB::table('compra_detalles')->where('producto_id', $productoId)->sum('existencia');
                $unidades = $disponible >= 2 && mt_rand(1, 5) === 1 ? 2 : 1;
                $precio = round((float) $this->ventas->precioActual($producto), 2);

                $lineas[] = ['producto_id' => $productoId, 'cantidad' => $unidades, 'precio_unitario' => $precio];
                $subtotal += $unidades * $precio;
            }

            $descuento = mt_rand(1, 5) === 1 ? round($subtotal * [0.05, 0.1][mt_rand(0, 1)] / 10) * 10 : 0;
            $total = $subtotal - $descuento;
            $efectivo = mt_rand(1, 100) <= 65;
            $cliente = mt_rand(1, 100) <= 60 ? $clientes[mt_rand(0, 24)] : null;
            $usuario = $this->usuarios[mt_rand(0, count($this->usuarios) - 1)];

            $venta = $this->ventas->registrar([
                'fecha' => $fecha->format('Y-m-d H:i:s'),
                'cliente_id' => $cliente?->id,
                'cliente_nombre' => $cliente ? null : (mt_rand(0, 1) ? 'Consumidor final' : null),
                'forma_pago' => $efectivo ? 'Efectivo' : 'Transferencia',
                'referencia_pago' => $efectivo ? null : (string) mt_rand(10000000, 99999999),
                'monto_recibido' => $efectivo ? ceil($total / 100) * 100 : null,
                'descuento' => $descuento,
                'observaciones' => mt_rand(1, 6) === 1 ? 'Encargo apartado por WhatsApp.' : null,
                'lineas' => $lineas,
            ], $usuario->id);

            $venta->forceFill(['created_at' => $fecha, 'updated_at' => $fecha])->saveQuietly();
            $this->creado['ventas'][] = $venta->id;

            $this->bitacora(
                'crear',
                'Ventas',
                "Registró la venta {$venta->numero} por L. " . number_format($venta->total, 2) . " ({$venta->forma_pago})",
                $venta,
                $fecha,
                $usuario
            );

            if (mt_rand(1, 4) === 1) {
                $this->bitacora('imprimir', 'Ventas', "Abrió el comprobante de la venta {$venta->numero} para imprimir", $venta, $fecha->copy()->addMinutes(2), $usuario);
            }

            // Una de cada veinte se anula (devolución)
            if (mt_rand(1, 20) === 1) {
                $this->ventas->anular($venta, 'La clienta devolvió el producto.');
                $anulada = $fecha->copy()->addHours(mt_rand(2, 30));
                $venta->forceFill(['anulada_at' => $anulada])->saveQuietly();
                $this->bitacora('anular', 'Ventas', "Anuló la venta {$venta->numero} por L. " . number_format($venta->total, 2) . '. Motivo: La clienta devolvió el producto.', $venta, $anulada, $usuario);
            }
        }
    }

    private function crearIngresos(): void
    {
        $desde = Carbon::parse('2026-10-01');

        foreach ($this->usuarios as $indice => $usuario) {
            $navegador = self::NAVEGADORES[$indice % count(self::NAVEGADORES)];

            for ($dia = $desde->copy(); $dia->lte(now()); $dia->addDay()) {
                if ($dia->isSunday() || mt_rand(1, 100) > 70) {
                    continue;
                }

                $cuando = $dia->copy()->setTime(mt_rand(7, 9), mt_rand(0, 59));

                if ($cuando->gt(now())) {
                    continue;
                }

                $ingreso = InicioSesion::forceCreate([
                    'user_id' => $usuario->id,
                    'ip' => '192.168.1.' . (20 + $indice),
                    'navegador' => $navegador,
                    'created_at' => $cuando,
                ]);
                $this->creado['ingresos'][] = $ingreso->id;

                $this->bitacora('sesion', 'Sesión', 'Inició sesión', null, $cuando, $usuario);
            }

            $ultimo = InicioSesion::where('user_id', $usuario->id)->latest('created_at')->first();

            if ($ultimo && in_array($usuario->id, $this->creado['usuarios'], true)) {
                $usuario->forceFill(['ultimo_ingreso_at' => $ultimo->created_at])->saveQuietly();
            }
        }

        // Un par de intentos fallidos para que se vean en la bitácora
        foreach (['karla', 'admin'] as $i => $intento) {
            $cuando = now()->subDays(3 + $i * 5)->setTime(22, 10 + $i);
            $this->bitacora('seguridad', 'Sesión', "Intento fallido de inicio de sesión con «{$intento}»", null, $cuando, null, true);
        }
    }

    private function horaAlAzar(): string
    {
        return sprintf('%02d:%02d', mt_rand(8, 17), [0, 30][mt_rand(0, 1)]);
    }

    /*
     * Escribe en la bitácora con la fecha de la acción (no la de hoy).
     */
    private function bitacora(string $accion, string $modulo, string $descripcion, $sujeto, Carbon $cuando, ?User $usuario = null, bool $sinUsuario = false): void
    {
        if (! $sinUsuario) {
            $usuario ??= $this->usuarios[mt_rand(0, count($this->usuarios) - 1)] ?? null;
        }

        $indice = $usuario ? array_search($usuario->id, array_map(fn ($u) => $u->id, $this->usuarios), true) : 0;

        $actividad = Actividad::forceCreate([
            'user_id' => $usuario?->id,
            'usuario' => $usuario?->name,
            'accion' => $accion,
            'modulo' => $modulo,
            'descripcion' => mb_substr($descripcion, 0, 500),
            'sujeto_tipo' => $sujeto ? class_basename($sujeto) : null,
            'sujeto_id' => $sujeto?->getKey(),
            'ip' => '192.168.1.' . (20 + (int) $indice),
            'navegador' => self::NAVEGADORES[(int) $indice % count(self::NAVEGADORES)],
            'metodo' => $accion === 'sesion' ? 'POST' : null,
            'ruta' => null,
            'created_at' => $cuando->gt(now()) ? now() : $cuando,
        ]);

        $this->creado['actividades'][] = $actividad->id;
    }

    /*
    |----------------------------------------------------------------------
    | Quitar
    |----------------------------------------------------------------------
    */
    public function quitar(callable $aviso): array
    {
        if (! self::cargados()) {
            throw new RuntimeException('No hay datos de demostración cargados.');
        }

        $creado = json_decode(Storage::disk('local')->get(self::ARCHIVO), true);

        DB::transaction(function () use ($creado, $aviso) {
            // 1. Ventas: devolver al inventario lo que se vendió (también de viajes reales)
            $aviso('Ventas…');
            foreach (Venta::whereIn('id', $creado['ventas'])->get() as $venta) {
                if (! $venta->anulada) {
                    $this->ventas->anular($venta, 'Datos de demostración retirados.');
                }
            }
            Venta::whereIn('id', $creado['ventas'])->delete(); // detalles y lotes se borran en cascada

            // 2. Viajes de demostración y los productos que solo existían por ellos
            $aviso('Viajes y productos…');
            Compra::whereIn('id', $creado['compras'])->delete();
            Producto::whereIn('id', $creado['productos'])
                ->whereDoesntHave('detalles')
                ->whereDoesntHave('ventaDetalles')
                ->delete();

            // 3. Citas (sus abonos se borran en cascada) y clientas
            $aviso('Citas y clientas…');
            Cita::whereIn('id', $creado['citas'])->delete();
            Cliente::whereIn('id', $creado['clientes'])->delete();

            // 4. Bitácora, ingresos y usuarios de demostración
            $aviso('Bitácora y usuarios…');
            Actividad::whereIn('id', $creado['actividades'])->delete();
            InicioSesion::whereIn('id', $creado['ingresos'])->delete();
            InicioSesion::whereIn('user_id', $creado['usuarios'])->delete();
            Actividad::whereIn('user_id', $creado['usuarios'])->delete();
            User::whereIn('id', $creado['usuarios'])->delete();
        });

        Storage::disk('local')->delete(self::ARCHIVO);

        return array_map('count', $creado);
    }
}
