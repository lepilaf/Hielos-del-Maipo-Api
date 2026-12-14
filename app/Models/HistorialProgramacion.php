<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialProgramacion extends Model
{
    protected $fillable = [
        'programacion_entrega_id',
        'fecha_anterior',
        'fecha_nueva',
        'franja_anterior',
        'franja_nueva',
        'motivo',
        'fecha_modificacion'
    ];

    public function programacionEntrega()
    {
        return $this->belongsTo(ProgramacionEntrega::class);
    }
}