<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('servicio', function (Blueprint $table) {
            $table->id('id_servicio');
            $table->unsignedBigInteger('id_cliente');
            $table->unsignedBigInteger('id_equipo');
            $table->unsignedBigInteger('id_tecnico')->nullable();
            $table->date('fecha_recepcion');
            $table->text('problema_reportado')->nullable();
            $table->text('diagnostico')->nullable();
            $table->text('solucion')->nullable();
            $table->enum('estado', ['recibido', 'reparando', 'finalizado', 'entregado'])->default('recibido');
            $table->date('fecha_entrega')->nullable();
            $table->timestamps();

            $table->foreign('id_cliente')->references('id_cliente')->on('clientes')->cascadeOnDelete();
            $table->foreign('id_tecnico')->references('id_tecnico')->on('tecnico')->nullOnDelete();
            $table->foreign('id_equipo')->references('id_equipo')->on('equipo')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicio');
    }
};
