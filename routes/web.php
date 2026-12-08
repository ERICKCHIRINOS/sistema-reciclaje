<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\OperacionController;
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::name('sitios.')->group(function () {
//     Route::view('/inicio', 'sitios.inicio')->name('inicio');
//     Route::view('/materiales', 'sitios.materiales')->name('materiales');
//     Route::view('/nosotros', 'sitios.nosotros')->name('nosotros');
//     Route::view('/galeria', 'sitios.galeria')->name('galeria');
//     Route::view('/servicios', 'sitios.servicios')->name('servicios');
//     Route::view('/contacto', 'sitios.contacto')->name('contacto');
//     Route::view('/paquetes', 'sitios.paquetes.index')->name('paquetes.index');
//     Route::view('/paquetes/detalle/{slug?}', 'sitios.paquetes.detalle')->name('paquetes.detalle');
// });

Route::name('sitios.')->group(function () {
    Route::view('/', 'sitios.inicio')->name('inicio');
    Route::view('/nosotros', 'sitios.nosotros')->name('nosotros');
    Route::view('/servicios', 'sitios.servicios')->name('servicios');
    Route::view('/galeria', 'sitios.galeria')->name('galeria');
    Route::view('/contacto', 'sitios.contacto')->name('contacto');

    Route::get('/materiales', [LandingController::class, 'materiales'])->name('materiales');
    Route::get('/paquetes', [LandingController::class, 'paquetes'])->name('paquetes.index');
    Route::get('/paquetes/detalle/{paquete}', [LandingController::class, 'detallePaquete'])->name('paquetes.detalle');
});

// Proteccion de rutas crud
Route::prefix('panel')->middleware(['auth'])->group(function () {



    Route::middleware('role:administrador')->group(function () {
        Route::resource('empleados', EmpleadoController::class);
    });

    Route::middleware('role:administrador,empleado')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('clientes', ClienteController::class);
        Route::resource('materiales', MaterialController::class)->parameters(['materiales' => 'material']);
        Route::resource('equipos', EquipoController::class);
        Route::resource('paquetes', PaqueteController::class);

        Route::resource('pagos', PagoController::class)->except(['index']);
    });

    Route::middleware('role:administrador,empleado,cliente')->group(function () {
        Route::resource('operaciones', OperacionController::class)->parameters(['operaciones' => 'operacion']);

        Route::get('pagos', [PagoController::class, 'index'])->name('pagos.index');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
