<?php

use App\Http\Controllers\ProfileController;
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

Route::view('/plan-b', 'welcome')->name('plan-b');

Route::name('sitios.')->group(function () {
    Route::view('/', 'sitios.inicio')->name('inicio'); 
    Route::view('/nosotros', 'sitios.nosotros')->name('nosotros');
    Route::view('/servicios', 'sitios.servicios')->name('servicios');
    Route::view('/materiales', 'sitios.materiales')->name('materiales');
    Route::view('/galeria', 'sitios.galeria')->name('galeria');
    Route::view('/contacto', 'sitios.contacto')->name('contacto');
    Route::view('/paquetes', 'sitios.paquetes.index')->name('paquetes.index');
    Route::view('/paquetes/detalle/{slug?}', 'sitios.paquetes.detalle')->name('paquetes.detalle');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
