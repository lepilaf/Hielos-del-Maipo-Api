<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitud_pedidos', function (Blueprint $table): void {
            $table->id();
            $table->string('cliente', 100);
            $table->unsignedInteger('cantidad');
            $table->date('fecha_requerida');
            $table->enum('estado', [
                'pendiente',
                'confirmado',
                'en_preparacion',
                'despachado',
                'entregado',
                'cancelado',
            ])->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->timestamps();
 
            $table->index('estado');
            $table->index('fecha_requerida');
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('solicitud_pedidos');
    }
};