<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_estado')->constrained('estados_mesa')->default(1);
            $table->string('area'); // 'Planta Baja', 'Terraza', 'Barra'
            $table->string('nombre_identificador'); // 'Mesa 1', 'Mesa 2'
            $table->boolean('es_activa')->default(true);

            $table->index(['id_sucursal', 'id_estado'], 'ix_mesa_sucursal_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas_areas');
    }
};
