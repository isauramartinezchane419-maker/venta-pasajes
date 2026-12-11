<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->foreignId('ruta_id')->nullable()->constrained('rutas')->nullOnDelete();
            $table->foreignId('bus_id')->nullable()->constrained('buses')->nullOnDelete();
            $table->string('ruta_nombre')->nullable();
            $table->string('bus_nombre')->nullable();
            $table->date('fecha');
            $table->string('hora_salida');
            $table->string('hora_llegada');
            $table->decimal('precio', 8, 2);
            $table->string('chofer')->nullable();
            $table->string('estado')->default('Programado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};