<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {


        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->foreign('owner_id')->references('id')->on('owner')->onDelete('cascade');
            $table->string('nombre');
            $table->integer('edad');
            $table->string('genero');
            $table->foreignId('especie_id')
                ->constrained('species')
                ->onDelete('cascade');
            $table->string('raza')->nullable();
            $table->double('peso')->nullable();
            $table->double('altura')->nullable();
            $table->text('padecimiento')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
