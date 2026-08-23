<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('variantes_producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_producto')->constrained('productos')->cascadeOnDelete();
            $table->string('nombre_variante')->default('Estándar'); // 'Chica', 'Grande', '600ml'
            $table->string('sku')->nullable()->unique('ux_variante_sku');
            $table->string('codigo_barras')->nullable()->unique('ux_variante_barcode');
            $table->decimal('precio_costo', 12, 4)->default(0.0000);
            $table->decimal('precio_venta', 12, 4)->default(0.0000);
            $table->timestamps();

            $table->index('id_producto', 'ix_variante_producto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('variantes_producto');
    }
};
