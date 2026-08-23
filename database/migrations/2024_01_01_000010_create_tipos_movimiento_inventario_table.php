<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_movimiento_inventario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // 'venta', 'compra', 'ajuste_merma', 'ajuste_sobrante', 'traspaso_entrada', 'traspaso_salida'
            $table->boolean('afecta_positivo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_movimiento_inventario');
    }
};
