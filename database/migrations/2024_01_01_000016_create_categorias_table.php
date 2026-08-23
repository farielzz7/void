<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('id_padre')->nullable()->constrained('categorias')->nullOnDelete();
            $table->string('nombre');
            $table->string('color_hex', 7)->default('#1E293B');
            $table->string('icono')->nullable();
            $table->boolean('es_activa')->default(true);

            $table->index('id_business', 'ix_categoria_business');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
