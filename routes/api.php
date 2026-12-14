<?php

use App\Http\Controllers\Api\ProgramacionEntregaController;
use App\Http\Controllers\Api\SolicitudPedidoController;
use Illuminate\Support\Facades\Route;

Route::apiResource(
    'solicitudes-pedidos',
    SolicitudPedidoController::class
)->parameters([
    'solicitudes-pedidos' => 'solicitudPedido',
]);

Route::apiResource(
    'programaciones-entrega',
    ProgramacionEntregaController::class
)->parameters([
    'programaciones-entrega' => 'programacionEntrega',
]);