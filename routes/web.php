<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoControllerIHN;
use App\Http\Controllers\EstadisticasControllerIHN;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('videojuegos')->group(function () {
    Route::get('/', [VideojuegoControllerIHN::class, 'index']);
    Route::get('/plataformas', [VideojuegoControllerIHN::class, 'plataformas']);
    Route::get('/{id}', [VideojuegoControllerIHN::class, 'show']);
});

Route::get('/estadisticas', EstadisticasControllerIHN::class);

Route::get('/login', fn () => 'Pantalla de login')->name('login');