<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProgramacionEntrega;
use App\Models\SolicitudPedido;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\HistorialProgramacion;
use Illuminate\Support\Facades\DB;

class ProgramacionEntregaController extends Controller  
{
    public function index(): JsonResponse
    {
        $programaciones = ProgramacionEntrega::with('solicitudPedido')
            ->orderBy('id')
            ->paginate(5);

        return response()->json($programaciones);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'solicitud_pedido_id' => 'required|exists:solicitud_pedidos,id',
            'fecha_entrega' => 'required|date',
            'franja_horaria' => 'required|string|max:100',
            'estado' => 'required|in:PROGRAMADA,REPROGRAMADA,ENTREGADA,CANCELADA',
            'observacion' => 'nullable|string'
        ]);

        $programacion = ProgramacionEntrega::create($datos);

        return response()->json([
            'mensaje' => 'Programación creada correctamente.',
            'datos' => $programacion
        ], 201);
    }

    public function show(ProgramacionEntrega $programacionEntrega): JsonResponse
    {
        return response()->json([
            'datos' => $programacionEntrega->load('solicitudPedido')
        ]);
    }

   public function update(
    Request $request,
    ProgramacionEntrega $programacionEntrega
): JsonResponse
{
    $datos = $request->validate([
        'fecha_entrega' => 'sometimes|date',
        'franja_horaria' => 'sometimes|string|max:100',
        'estado' => 'sometimes|in:PROGRAMADA,REPROGRAMADA,ENTREGADA,CANCELADA',
        'observacion' => 'nullable|string'
    ]);

    DB::transaction(function () use (
        $programacionEntrega,
        $datos
    ) {
        $fechaAnterior = $programacionEntrega->fecha_entrega;
        $franjaAnterior = $programacionEntrega->franja_horaria;

        $programacionEntrega->update($datos);

        if (
            isset($datos['fecha_entrega']) ||
            isset($datos['franja_horaria'])
        ) {
            HistorialProgramacion::create([
                'programacion_entrega_id' => $programacionEntrega->id,
                'fecha_anterior' => $fechaAnterior,
                'fecha_nueva' => $programacionEntrega->fecha_entrega,
                'franja_anterior' => $franjaAnterior,
                'franja_nueva' => $programacionEntrega->franja_horaria,
                'motivo' => 'Reprogramación de entrega',
                'fecha_modificacion' => now()
            ]);
        }
    });

    return response()->json([
        'mensaje' => 'Programación actualizada correctamente.',
        'datos' => $programacionEntrega->fresh()
    ]);
}

    public function destroy(
        ProgramacionEntrega $programacionEntrega
    ): JsonResponse
    {
        $programacionEntrega->delete();

        return response()->json([
            'mensaje' => 'Programación eliminada correctamente.'
        ]);
    }
}