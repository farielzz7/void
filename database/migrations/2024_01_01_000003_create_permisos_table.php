<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permisos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('clave_permiso')->unique(); // 'pos.vender', 'pos.cancelar', 'caja.corte', 'inventario.ajustar'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permisos');
    }
};
