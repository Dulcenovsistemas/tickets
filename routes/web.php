<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ZonaController;
use App\Http\Controllers\Admin\SucursalController;
use App\Http\Controllers\Admin\SupervisorController;
use App\Http\Controllers\Admin\UsuarioSucursalController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ManualController;
use App\Http\Controllers\CategoriaManualController;
use App\Http\Controllers\Admin\GestorManualesController;



Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes([
    'register' => false,
]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('zonas', ZonaController::class)
        ->except(['show', 'destroy']);

    Route::patch('/zonas/{zona}/estado', [ZonaController::class, 'cambiarEstado'])
        ->name('zonas.estado');

    Route::resource('sucursales', SucursalController::class)
        ->parameters(['sucursales' => 'sucursal'])
        ->except(['show', 'destroy']);

    Route::patch('/sucursales/{sucursal}/estado', [SucursalController::class, 'cambiarEstado'])
        ->name('sucursales.estado');

    Route::resource('supervisores', SupervisorController::class)
        ->parameters(['supervisores' => 'supervisor'])
        ->except(['show', 'destroy']);

    Route::resource('usuarios-sucursal', UsuarioSucursalController::class)
        ->parameters(['usuarios-sucursal' => 'usuarioSucursal'])
        ->except(['show', 'destroy']);

    Route::resource('gestores-manuales', GestorManualesController::class)
        ->parameters(['gestores-manuales' => 'gestor'])
        ->except(['show', 'destroy']);


    Route::get('/tickets', [TicketController::class, 'index'])
        ->name('tickets.index');

    Route::get('/tickets/create', [TicketController::class, 'create'])
        ->middleware('role:admin|redes|sucursal')
        ->name('tickets.create');

    Route::post('/tickets', [TicketController::class, 'store'])
        ->middleware('role:admin|redes|sucursal')
        ->name('tickets.store');

    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
        ->name('tickets.show');

    Route::post('/tickets/{ticket}/verificaciones', [TicketController::class, 'verificar'])
        ->whereNumber('ticket')
        ->name('tickets.verificaciones.store');

    Route::post('/tickets/{ticket}/cerrar', [TicketController::class, 'cerrar'])
        ->whereNumber('ticket')
        ->name('tickets.cerrar');

});


// ========================================
// MÓDULO DE MANUALES
// ========================================

Route::middleware(['auth'])->group(function () {

    // Biblioteca disponible para todos los usuarios
    Route::get('/manuales', [ManualController::class, 'index'])
        ->name('manuales.index');

    Route::get('/manuales/{manual}/ver', [ManualController::class, 'show'])
        ->name('manuales.show');

    // Administración exclusiva
    Route::middleware(['gestionar.manuales'])->group(function () {

        Route::get('/manuales/categorias', [CategoriaManualController::class, 'index'])
            ->name('manuales.categorias.index');

        Route::post('/manuales/categorias', [CategoriaManualController::class, 'store'])
            ->name('manuales.categorias.store');

        Route::put('/manuales/categorias/{categoriaManual}', [CategoriaManualController::class, 'update'])
            ->name('manuales.categorias.update');

        Route::patch('/manuales/categorias/{categoriaManual}/estado', [CategoriaManualController::class, 'toggleActivo'])
            ->name('manuales.categorias.toggle');


        
        Route::get('/manuales/crear', [ManualController::class, 'create'])
            ->name('manuales.create');

        Route::post('/manuales', [ManualController::class, 'store'])
            ->name('manuales.store');

        Route::get('/manuales/{manual}/editar', [ManualController::class, 'edit'])
            ->name('manuales.edit');

        Route::put('/manuales/{manual}', [ManualController::class, 'update'])
            ->name('manuales.update');

        Route::delete('/manuales/{manual}', [ManualController::class, 'destroy'])
            ->name('manuales.destroy');


    });

});

