<?php

use App\Http\Controllers\Fidelidad\FidelidadController;
use Illuminate\Support\Facades\Route;

Route::post('/fidelidad/registrar-compra', [FidelidadController::class, 'registrarCompra']);

Route::post('/fidelidad/canjear', [FidelidadController::class, 'canjearRecompensa']);

Route::get('/fidelidad/estado/{qr_token}', [FidelidadController::class, 'estado']);