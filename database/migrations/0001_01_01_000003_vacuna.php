<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('vacuna', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->foreignId('category_id')
                ->constrained('species')
                ->onDelete('cascade');
            $table->string('dosis');
            $table->date('fecha');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('vacuna');
    }
};
