<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->foreignId('salida_id')->constrained('salidas')->onDelete('cascade');
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('dni_pasajero');
            $table->string('nombre_pasajero');
            $table->string('metodo_pago')->default('Efectivo');
            $table->decimal('total', 8, 2)->default(0.00);
            $table->string('estado')->default('Confirmado'); // Confirmado, Reservado, Anulado
            $table->timestamps();
        });

        Schema::create('boletos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->onDelete('cascade');
            $table->foreignId('salida_id')->constrained('salidas')->onDelete('cascade');
            $table->string('asiento');
            $table->decimal('precio', 8, 2);
            $table->string('estado')->default('Confirmado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boletos');
        Schema::dropIfExists('ventas');
    }
};

