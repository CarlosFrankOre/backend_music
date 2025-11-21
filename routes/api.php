<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MensajeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoint: POST /api/mensajes
// Función: Recibe y almacena un nuevo mensaje de contacto.
Route::post('/mensajes', [MensajeController::class, 'store'])
    ->name('api.mensajes.store'); // Nombre opcional para referencia interna
Route::get('/mensajes', [MensajeController::class, 'index'])
    ->name('api.mensajes.index'); // Nombre opcional para referencia interna