<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\CompraDetalleController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ConfiguracionCompraController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\SeguridadController;
use Illuminate\Support\Facades\Route;

// La raíz siempre lleva al login (o al panel si ya hay sesión)
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
})->name('inicio');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('/profile', ProfileController::class);

    // PIN de seguridad para las secciones protegidas
    Route::get('/seguridad/pin', [SeguridadController::class, 'mostrar'])->name('seguridad.pin');
    Route::post('/seguridad/pin', [SeguridadController::class, 'verificar'])->name('seguridad.verificar');
    Route::post('/seguridad/bloquear', [SeguridadController::class, 'bloquear'])->name('seguridad.bloquear');

    // Secciones protegidas: piden el PIN antes de entrar (ver config/seguridad.php)
    Route::middleware('pin')->group(function () {

        // Usuarios autorizados
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}', [UsuarioController::class, 'show'])->name('usuarios.show');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::put('/usuarios/{usuario}/password', [UsuarioController::class, 'cambiarPassword'])->name('usuarios.password');
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

        // Bitácora de actividad
        Route::get('/bitacora', [BitacoraController::class, 'index'])->name('bitacora.index');
        Route::get('/bitacora/exportar', [BitacoraController::class, 'exportar'])->name('bitacora.exportar');

        // Reportes
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/pdf', [ReporteController::class, 'pdf'])->name('reportes.pdf');
        Route::get('/reportes/excel', [ReporteController::class, 'excel'])->name('reportes.excel');
    });

    // "crear" va antes de /ventas/{venta} para que no se confunda con un id
    Route::get('/ventas/crear', [VentaController::class, 'create'])
    ->name('ventas.create');

    Route::get('/ventas/{venta}/comprobante', [VentaController::class, 'comprobante'])
    ->name('ventas.comprobante');
    Route::get('/ventas/{venta}', [VentaController::class, 'show'])
    ->name('ventas.show');

    Route::get('/ventas', [VentaController::class, 'index'])
    ->name('ventas.index');

    Route::get('/ventas/{venta}/foto-transferencia', [VentaController::class, 'fotoTransferencia'])
    ->name('ventas.foto-transferencia');

    Route::patch('/ventas/{venta}/anular', [VentaController::class, 'anular'])
    ->name('ventas.anular');

    Route::post('/ventas', [VentaController::class, 'store'])
    ->name('ventas.store');


    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    

    Route::patch('clientes/{id}/deshabilitar', [ClienteController::class, 'deshabilitar'])->name('clientes.deshabilitar');
    Route::get('/veractivas', [ClienteController::class, 'verDeshabilitadas'])->name('clientes.veractivas');
    Route::patch('/activar/{id}', [ClienteController::class, 'activar'])->name('clientes.activar');
    Route::post('/clientes/registrar-desde-cita/{cita}', [ClienteController::class, 'guardarDesdeCita'])->name('clientes.guardarDesdeCita');
    Route::get('/clientes/registrar-desde-cita/{cita}', [ClienteController::class, 'registarDesdeCita'])->name('clientes.registrarDesdeCita');
    Route::resource('/clientes', ClienteController::class);

   

    // Seccion Viajes de compra
    Route::get('/configuracion-compras', [ConfiguracionCompraController::class, 'index'])->name('configuracion.compras');
    Route::put('/configuracion-compras/parametros', [ConfiguracionCompraController::class, 'actualizarParametros'])->name('configuracion.compras.parametros');
    Route::post('/configuracion-compras/categorias', [ConfiguracionCompraController::class, 'guardarCategoria'])->name('configuracion.categorias.store');
    Route::put('/configuracion-compras/categorias/{categoria}', [ConfiguracionCompraController::class, 'actualizarCategoria'])->name('configuracion.categorias.update');
    Route::patch('/configuracion-compras/categorias/{categoria}/estado', [ConfiguracionCompraController::class, 'cambiarEstadoCategoria'])->name('configuracion.categorias.estado');

    Route::delete('/compras/{compra}/detalles/{detalle}',[CompraDetalleController::class, 'destroy'])->name('compras.detalles.destroy');
    Route::put('/compras/{compra}/detalles/{detalle}',[CompraDetalleController::class, 'update'])->name('compras.detalles.update');
    Route::get('/compras/productos/buscar',[CompraDetalleController::class, 'buscarProductos'])->name('compras.productos.buscar');
    Route::patch('/compras/{compra}/estado',[CompraController::class, 'cambiarEstado'])->name('compras.estado');
// Seccion Citas
    Route::put('/citas/{cita}/pagar', [CitaController::class, 'pagar'])->name('citas.pagar');
    Route::put('/citas/{cita}/abonar', [CitaController::class, 'abonar'])->name('citas.abonar');
    Route::put('/citas/{id}', [CitaController::class, 'update'])->name('citas.update');
    Route::put('/citas/{id}/cancelar', [CitaController::class,'cancelar'])->name('citas.cancelar');
    Route::get('/citas/reporte', [CitaController::class,'reporte'])->name('citas.reporte');
    Route::get('/citas/{cita}/pdf', [CitaController::class,'pdf'])->name('citas.pdf');
   Route::post(
    '/citas/nueva/{cliente}/historial',
    [CitaController::class, 'storeDesdeHistorial']
)->name('citas.storeDesdeHistorial');
    Route::get(
    '/citas/nueva/{cliente}/historial',
    [CitaController::class, 'createDesdeHistorial']
)->name('citas.createDesdeHistorial');
    Route::get('/citas/nueva/{cliente}', [CitaController::class, 'nuevaCitaCliente'])->name('citas.nuevaCliente');
    // Historial general de todas las citas (va antes de /citas/{cita})
    Route::get('/citas/historial', [CitaController::class, 'historialGeneral'])->name('citas.historialGeneral');
    Route::get('/citas/historial/{cliente}', [CitaController::class, 'historial'])->name('citas.historial');
    Route::get('/citas/saldos-pendientes', [CitaController::class, 'saldosPendientes'])->name('citas.saldos');
    Route::redirect('/citas/pasadas', '/citas/saldos-pendientes');
    // Las canceladas se ven en el historial (de cada clienta y general)
    Route::get('/citas/canceladas', [CitaController::class, 'verCanceladas'])->name('citas.canceladas');
    Route::get('/citas/pagadas', [CitaController::class, 'verPagadas'])->name('citas.verPagadas');
    Route::get('/citas/{id}/edit', [CitaController::class, 'edit'])->name('citas.edit');
    Route::get('/citas/{id}/abonar', [CitaController::class, 'obtenerAbono'])->name('citas.abonar');
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::resource('/citas', CitaController::class);

    
    Route::post('/compras/{compra}/productos',[CompraDetalleController::class,'store'])->name('compras.detalles.store');
    Route::get('/compras/{compra}/productos/create', [CompraDetalleController::class,'create'])->name('compras.detalles.create');
    Route::resource('compras',CompraController::class);
    
});

require __DIR__.'/auth.php';
;


