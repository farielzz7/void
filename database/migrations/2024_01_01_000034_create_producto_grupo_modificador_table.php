<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_grupo_modificador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_producto')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('id_grupo')->constrained('grupos_modificadores')->cascadeOnDelete();

            $table->unique(['id_producto', 'id_grupo'], 'ux_producto_grupo_mod');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_grupo_modificador');
    }
};
