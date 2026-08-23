<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turnos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_caja')->constrained('cajas')->cascadeOnDelete();
            $table->foreignId('id_usuario')->constrained('users');
            $table->decimal('monto_apertura', 12, 2);
            $table->decimal('monto_cierre_declarado', 12, 2)->nullable();
            $table->decimal('monto_cierre_calculado', 12, 2)->nullable();
            $table->decimal('diferencia', 12, 2)->nullable();
            $table->string('estado')->default('abierto'); // 'abierto', 'cerrado'
            $table->timestamp('fecha_apertura');
            $table->timestamp('fecha_cierre')->nullable();

            $table->index(['id_caja', 'estado'], 'ix_turno_caja_estado');
            $table->index('id_usuario', 'ix_turno_usuario');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turnos_caja');
    }
};
