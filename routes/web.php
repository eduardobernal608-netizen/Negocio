<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\DetalleVentaController;
use App\Http\Controllers\CalidadController;
use App\Http\Controllers\CategoriaServicioController;
use App\Http\Controllers\TipoProductoController;



Route::resource('productos', ProductoController::class);
Route::resource('marcas', MarcaController::class);
Route::resource('ventas', VentaController::class);
Route::resource('inventarios', InventarioController::class);
Route::resource('servicios', ServicioController::class);
Route::resource('detalle_ventas', DetalleVentaController::class);
Route::resource('calidades', CalidadController::class);
Route::resource('categoria_servicios', CategoriaServicioController::class);
Route::resource('tipo_productos', TipoProductoController::class);

Auth::routes();

Route::get('/', function () {
    return view('auth.login'); 
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
