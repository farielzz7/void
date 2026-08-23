<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_compra_detalle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_orden_compra')->constrained('ordenes_compra')->cascadeOnDelete();
            $table->foreignId('id_variante')->constrained('variantes_producto');
            $table->decimal('cantidad_pedida', 12, 4);
            $table->decimal('cantidad_recibida', 12, 4)->default(0.0000);
            $table->decimal('precio_costo_unitario', 12, 4);
            $table->decimal('subtotal', 12, 2);

            $table->index('id_orden_compra', 'ix_detalle_orden_compra');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_compra_detalle');
    }
};
