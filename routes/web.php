<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GestionPedidoController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\VerificarRol;
use Illuminate\Support\Facades\Route;

// PÁGINA PRINCIPAL
Route::get('/', function () {
    return view('welcome');
})->name('home');

// REDIRECCIÓN DESPUÉS DEL LOGIN
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

// MENÚ PÚBLICO
Route::get('/menu', [ProductController::class, 'categories'])
    ->name('products.categories');

Route::get('/menu/{category}', [ProductController::class, 'menu'])
    ->name('products.index');

// CONFIGURACIÓN DEL PRIMER ADMINISTRADOR
Route::middleware('auth')->group(function () {
    Route::get(
        '/configuracion/inicial',
        [UsuarioController::class, 'configuracionInicial']
    )->name('configuracion.inicial');

    Route::post(
        '/configuracion/inicial',
        [UsuarioController::class, 'crearPrimerAdministrador']
    )
    ->middleware('throttle:5,1')
    ->name('configuracion.inicial.guardar');
});

// CARRITO Y PEDIDOS DEL CLIENTE
Route::middleware([
    'auth',
    VerificarRol::class . ':cliente',
])->group(function () {

    Route::get('/carrito', [PedidoController::class, 'carrito'])
        ->name('carrito.index');

    Route::post('/carrito/agregar', [PedidoController::class, 'agregar'])
        ->name('carrito.agregar');

    Route::put('/carrito/{productId}', [PedidoController::class, 'actualizar'])
        ->name('carrito.actualizar');

    Route::delete('/carrito/{productId}', [PedidoController::class, 'quitar'])
        ->name('carrito.quitar');

    Route::post('/pedidos/confirmar', [PedidoController::class, 'confirmar'])
        ->name('pedidos.confirmar');

    Route::get('/mis-pedidos', [PedidoController::class, 'misPedidos'])
        ->name('pedidos.index');
});

// GESTIÓN DE PEDIDOS: ADMIN, CAJERO Y COCINERO
Route::middleware([
    'auth',
    VerificarRol::class . ':admin,cajero,cocinero',
])
->prefix('gestion')
->name('gestion.')
->group(function () {

    Route::get('/pedidos', [GestionPedidoController::class, 'index'])
        ->name('pedidos.index');

    Route::patch(
        '/pedidos/{pedido}/estado',
        [GestionPedidoController::class, 'actualizarEstado']
    )->name('pedidos.estado');
});

// ADMINISTRACIÓN: SOLO ADMIN
Route::middleware([
    'auth',
    VerificarRol::class . ':admin',
])
->prefix('admin')
->name('admin.')
->group(function () {

    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    Route::resource('products', ProductController::class)
        ->except(['show']);

    Route::get('/users', [UsuarioController::class, 'index'])
        ->name('users.index');

    Route::get('/users/{usuario}/edit', [UsuarioController::class, 'edit'])
        ->name('users.edit');

    Route::put('/users/{usuario}', [UsuarioController::class, 'update'])
        ->name('users.update');

    // Horarios de la cafetería
    Route::get('/horarios', [HorarioController::class, 'index'])
        ->name('horarios.index');

    Route::put('/horarios', [HorarioController::class, 'update'])
        ->name('horarios.update');
});
