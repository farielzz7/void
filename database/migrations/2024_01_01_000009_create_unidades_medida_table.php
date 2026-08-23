<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unidades_medida', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // 'Pieza', 'Kilogramo', 'Litro', 'Servicio'
            $table->string('clave_sat')->nullable(); // 'H87', 'KGM', 'LTR'
            $table->string('abreviatura', 10); // 'pza', 'kg', 'lt'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unidades_medida');
    }
};
