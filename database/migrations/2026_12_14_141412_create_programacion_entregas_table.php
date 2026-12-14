<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programacion_entregas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('solicitud_pedido_id')
                ->constrained('solicitud_pedidos')
                ->onDelete('cascade');

            $table->date('fecha_entrega');

            $table->string('franja_horaria');

            $table->enum('estado', [
                'PROGRAMADA',
                'REPROGRAMADA',
                'ENTREGADA',
                'CANCELADA'
            ])->default('PROGRAMADA');

            $table->text('observacion')->nullable();

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('programacion_entregas');
    }
};
