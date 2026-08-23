<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orden_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_orden')->constrained('ordenes')->cascadeOnDelete();
            $table->foreignId('id_variante')->constrained('variantes_producto');
            $table->decimal('cantidad', 12, 4);
            $table->decimal('precio_costo_congelado', 12, 4); // Para utilidad histórica exacta
            $table->decimal('precio_unitario_venta', 12, 2);
            $table->decimal('descuento', 12, 2)->default(0.00);
            $table->decimal('subtotal', 12, 2);
            $table->string('notas')->nullable(); // 'Sin cebolla', 'Término medio'

            $table->index('id_orden', 'ix_detalle_orden');
            $table->index('id_variante', 'ix_detalle_variante');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orden_detalles');
    }
};
