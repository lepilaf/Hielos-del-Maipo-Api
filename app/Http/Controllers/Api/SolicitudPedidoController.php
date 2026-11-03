<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\SolicitudPedido;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
 
class SolicitudPedidoController extends Controller
{
   public function index()
{
    $solicitudes = SolicitudPedido::orderBy('id', 'asc')->paginate(5);
 
    return response()->json($solicitudes);
}
 
    public function store(Request $request): JsonResponse
    {
        $datosValidados = $request->validate([
            'cliente' => ['required', 'string', 'max:100'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'fecha_requerida' => ['required', 'date'],
            'estado' => [
                'sometimes',
                Rule::in([
                    'pendiente',
                    'confirmado',
                    'en_preparacion',
                    'despachado',
                    'entregado',
                    'cancelado',
                ]),
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);
 
        $solicitud = SolicitudPedido::create($datosValidados);
 
        return response()->json([
            'mensaje' => 'Solicitud de pedido creada correctamente.',
            'datos' => $solicitud,
        ], 201);
    }
 
    public function show(
        SolicitudPedido $solicitudPedido
    ): JsonResponse {
        return response()->json([
            'datos' => $solicitudPedido,
        ], 200);
    }
 
    public function update(
        Request $request,
        SolicitudPedido $solicitudPedido
    ): JsonResponse {
        $datosValidados = $request->validate([
            'cliente' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],
            'cantidad' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
            ],
            'fecha_requerida' => [
                'sometimes',
                'required',
                'date',
            ],
            'estado' => [
                'sometimes',
                'required',
                Rule::in([
                    'pendiente',
                    'confirmado',
                    'en_preparacion',
                    'despachado',
                    'entregado',
                    'cancelado',
                ]),
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);
 
        $solicitudPedido->update($datosValidados);
 
        return response()->json([
            'mensaje' => 'Solicitud de pedido actualizada correctamente.',
            'datos' => $solicitudPedido->fresh(),
        ], 200);
    }
 
    public function destroy(
        SolicitudPedido $solicitudPedido
    ): JsonResponse {
        $solicitudPedido->delete();
 
        return response()->json([
            'mensaje' => 'Solicitud de pedido eliminada correctamente.',
        ], 200);
    }
}   