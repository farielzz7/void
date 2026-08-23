<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orden_detalle_modificadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_orden_detalle')->constrained('orden_detalles')->cascadeOnDelete();
            $table->foreignId('id_opcion_modificador')->constrained('opciones_modificador');
            $table->decimal('precio_cobrado', 10, 2);

            $table->index('id_orden_detalle', 'ix_detalle_mod_orden_detalle');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orden_detalle_modificadores');
    }
};
