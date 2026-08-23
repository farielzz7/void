<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->string('nombre'); // 'Caja Mostrador 1', 'Comandero Terraza'
            $table->boolean('es_activa')->default(true);

            $table->index('id_sucursal', 'ix_caja_sucursal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cajas');
    }
};
