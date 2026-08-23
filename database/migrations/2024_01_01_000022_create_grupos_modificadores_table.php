<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos_modificadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->string('nombre'); // 'Tipo de leche', 'Término de la carne', 'Extras'
            $table->boolean('es_obligatorio')->default(false);
            $table->integer('min_seleccion')->default(0);
            $table->integer('max_seleccion')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos_modificadores');
    }
};
