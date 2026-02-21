<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_owner');
            $table->foreign('id_owner')->references('id')->on('owner')->onDelete('cascade');
            $table->unsignedBigInteger('id_pet');
            $table->foreign('id_pet')->references('id')->on('pets')->onDelete('cascade');
            $table->unsignedBigInteger('id_veterinary');
            $table->foreign('id_veterinary')->references('id')->on('veterinary')->onDelete('cascade');
            $table->date('fecha');
            $table->time('hora_entrada');
            $table->time('hora_salida');
            $table->string('motivo');
            $table->string('recipe_medico')->nullable();
            $table->string('estado');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
