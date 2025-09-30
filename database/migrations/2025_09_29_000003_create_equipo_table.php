<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('equipo', function (Blueprint $table) {
            $table->id('id_equipo');
            $table->enum('tipo_equipo', ['laptop', 'smarphone', 'pc', 'impresora', 'otro'])->nullable();
            $table->string('modelo', 100)->nullable();
            $table->unsignedBigInteger('id_marca')->nullable();
            $table->foreign('id_marca')->references('id_marca')->on('marca')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo');
    }
};
