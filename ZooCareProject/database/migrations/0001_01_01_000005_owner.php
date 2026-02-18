<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('owner', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido');
            $table->integer('cedula')->unique();
            $table->string('telefono');
            $table->string('correo')->unique();
            $table->string('direccion');
            $table->unsignedBigInteger('id_veterinary')->nullable();
            $table->foreign('id_veterinary')->references('id')->on('veterinary')->onDelete('cascade');
            $table->string('password');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('owner');
    }
};
