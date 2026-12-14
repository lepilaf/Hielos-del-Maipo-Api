<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudPedido extends Model
{
    use HasFactory;

    protected $table = 'solicitud_pedidos';

    protected $fillable = [
        'cliente',
        'cantidad',
        'fecha_requerida',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'fecha_requerida' => 'date:Y-m-d',
        ];
    }

    public function programaciones()
    {
        return $this->hasMany(ProgramacionEntrega::class);
    }
}