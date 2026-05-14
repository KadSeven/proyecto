<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\PagoController;

Route::get('/', function () { return view('welcome'); });
Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Productos
    Route::get('productos/papelera', [ProductoController::class, 'papelera'])->name('productos.papelera');
    Route::post('productos/{id}/restaurar', [ProductoController::class, 'restaurar'])->name('productos.restaurar');
    Route::get('cambioestadoproducto', [ProductoController::class, 'cambioestadoproducto'])->name('cambioestadoproducto');
    Route::resource('productos', ProductoController::class);

    // Clientes
    Route::get('clientes/papelera', [ClienteController::class, 'papelera'])->name('clientes.papelera');
    Route::post('clientes/{id}/restaurar', [ClienteController::class, 'restaurar'])->name('clientes.restaurar');
    Route::get('cambioestadocliente', [ClienteController::class, 'cambioestadocliente'])->name('cambioestadocliente');
    Route::resource('clientes', ClienteController::class);

    // Facturas
    Route::get('facturas/papelera', [FacturaController::class, 'papelera'])->name('facturas.papelera');
    Route::post('facturas/{id}/restaurar', [FacturaController::class, 'restaurar'])->name('facturas.restaurar');
    Route::get('cambioestadofactura', [FacturaController::class, 'cambioestadofactura'])->name('cambioestadofactura');
    Route::resource('facturas', FacturaController::class);

    // Métodos de pago
    Route::get('metodo_pagos/papelera', [MetodoPagoController::class, 'papelera'])->name('metodo_pagos.papelera');
    Route::post('metodo_pagos/{id}/restaurar', [MetodoPagoController::class, 'restaurar'])->name('metodo_pagos.restaurar');
    Route::get('cambioestadometodopago', [MetodoPagoController::class, 'cambioestadometodopago'])->name('cambioestadometodopago');
    Route::resource('metodo_pagos', MetodoPagoController::class);

    // Pagos
    Route::get('pagos/papelera', [PagoController::class, 'papelera'])->name('pagos.papelera');
    Route::post('pagos/{id}/restaurar', [PagoController::class, 'restaurar'])->name('pagos.restaurar');
    Route::resource('pagos', PagoController::class);
});