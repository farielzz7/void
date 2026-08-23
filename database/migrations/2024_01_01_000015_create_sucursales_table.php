<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sucursales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->string('nombre');
            $table->text('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->boolean('es_matriz')->default(false);
            $table->boolean('es_activa')->default(true);
            $table->timestamps();

            $table->index('id_business', 'ix_sucursal_business');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sucursales');
    }
};
