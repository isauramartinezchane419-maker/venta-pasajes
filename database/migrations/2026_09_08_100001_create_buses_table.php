<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('unidad');
            $table->string('placa')->unique();
            $table->string('marca');
            $table->string('capacidad');
            $table->string('piso')->default('Piso Único / Regular 2+2');
            $table->string('estado')->default('Operativo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};