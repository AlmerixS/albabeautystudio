<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CitaController;

use App\Http\Controllers\CompraDetalleController;
use App\Http\Controllers\CompraController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('/profile', ProfileController::class);
    Route::patch('clientes/{id}/deshabilitar', [ClienteController::class, 'deshabilitar'])->name('clientes.deshabilitar');
    Route::get('/veractivas', [ClienteController::class, 'verDeshabilitadas'])->name('clientes.veractivas');
    Route::patch('/activar/{id}', [ClienteController::class, 'activar'])->name('clientes.activar');
    Route::resource('/clientes', ClienteController::class);

// Seccion Citas
    Route::put('/citas/{cita}/pagar', [CitaController::class, 'pagar'])->name('citas.pagar');
    Route::put('/citas/{cita}/abonar', [CitaController::class, 'abonar'])->name('citas.abonar');
    Route::put('/citas/{id}', [CitaController::class, 'update'])->name('citas.update');
    Route::put('/citas/{id}/cancelar', [CitaController::class,'cancelar'])->name('citas.cancelar');
    Route::get('/citas/reporte', [CitaController::class,'reporte'])->name('citas.reporte');
    Route::get('/citas/{cita}/pdf', [CitaController::class,'pdf'])->name('citas.pdf');
    Route::get('/citas/nueva/{cliente}', [CitaController::class, 'nuevaCitaCliente'])
    ->name('citas.nuevaCliente');
    Route::get('/citas/canceladas', [CitaController::class, 'verCanceladas'])->name('citas.canceladas');
    Route::get('/citas/pagadas', [CitaController::class, 'verPagadas'])->name('citas.verPagadas');
    Route::get('/citas/{id}/edit', [CitaController::class, 'edit'])->name('citas.edit');
    Route::get('/citas/{id}/abonar', [CitaController::class, 'obtenerAbono'])->name('citas.abonar');
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::resource('/citas', CitaController::class);

    
    Route::post('/compras/{compra}/productos',[CompraDetalleController::class,'store'])->name('compras.detalles.store');Route::get('/compras/{compra}/productos/create', [CompraDetalleController::class,'create'])->name('compras.detalles.create');
    Route::resource('compras',CompraController::class);
    
});

require __DIR__.'/auth.php';
;


