<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('precios_sucursal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_variante')->constrained('variantes_producto')->cascadeOnDelete();
            $table->decimal('precio_venta', 12, 4);
            $table->timestamp('vigente_desde');
            $table->timestamp('created_at')->nullable();

            $table->unique(['id_sucursal', 'id_variante'], 'ux_precio_sucursal_variante');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('precios_sucursal');
    }
};
