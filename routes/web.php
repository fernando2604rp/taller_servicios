<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\ServicioController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resources([
    'clientes' => ClienteController::class,
    'tecnico' => TecnicoController::class,
    'marca' => MarcaController::class,
    'equipo' => EquipoController::class,
    'servicio' => ServicioController::class,
]);
