<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_sucursal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_variante')->constrained('variantes_producto')->cascadeOnDelete();
            $table->decimal('stock_actual', 12, 4)->default(0.0000);
            $table->decimal('stock_minimo', 12, 4)->nullable()->default(5.0000);
            $table->decimal('stock_maximo', 12, 4)->nullable();

            $table->unique(['id_sucursal', 'id_variante'], 'ux_stock_sucursal_var');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_sucursal');
    }
};
