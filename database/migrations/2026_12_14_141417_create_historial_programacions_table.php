<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_programacions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('programacion_entrega_id')
                ->constrained('programacion_entregas')
                ->onDelete('cascade');

            $table->date('fecha_anterior');

            $table->date('fecha_nueva');

            $table->string('franja_anterior');

            $table->string('franja_nueva');

            $table->string('motivo');

            $table->timestamp('fecha_modificacion');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_programacions');
    }
};