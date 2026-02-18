<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('veterinary', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('cedula')->unique();
            $table->string('telefono');
            $table->string('correo')->unique();
            $table->string('direccion');
            $table->string('password');
            $table->unsignedBigInteger('id_tuition');
            $table->foreign('id_tuition')->references('id')->on('tuitions')->onDelete('cascade');
            $table->string('MPPS')->unique();
            $table->foreignId('especialidad_id')
                ->constrained('specialties')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('veterinary');
    }
};
