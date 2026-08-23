<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recetas_insumos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_producto_elaborado')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('id_variante_insumo')->constrained('variantes_producto')->cascadeOnDelete();
            $table->decimal('cantidad_utilizada', 12, 4); // Ej. 0.2500 (kg de carne por hamburguesa)

            $table->index('id_producto_elaborado', 'ix_receta_producto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recetas_insumos');
    }
};
