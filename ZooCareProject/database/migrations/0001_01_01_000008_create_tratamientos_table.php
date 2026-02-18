<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tratamientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_cita');
            $table->foreign('id_cita')->references('id')->on('citas')->onDelete('cascade');
            $table->string('enfermedad');
            $table->foreignId('vacuna_id')->nullable()->constrained('vacuna')->onDelete('cascade');
            $table->text('descripcion');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('estado', ['En proceso', 'Completado', 'Finalizado'])->default('En proceso');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tratamientos');
    }
};
