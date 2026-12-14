<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramacionEntrega extends Model
{
    protected $fillable = [
        'solicitud_pedido_id',
        'fecha_entrega',
        'franja_horaria',
        'estado',
        'observacion'
    ];

    public function solicitudPedido()
    {
        return $this->belongsTo(SolicitudPedido::class);
    }

    public function historial()
    {
        return $this->hasMany(HistorialProgramacion::class);
    }
}