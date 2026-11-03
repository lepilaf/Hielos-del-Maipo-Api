<?php
 
use App\Http\Controllers\Api\SolicitudPedidoController;
use Illuminate\Support\Facades\Route;
 
Route::apiResource(
    'solicitudes-pedidos',
    SolicitudPedidoController::class
)->parameters([
    'solicitudes-pedidos' => 'solicitudPedido',
]);