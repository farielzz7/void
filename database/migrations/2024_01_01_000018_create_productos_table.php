<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('id_categoria')->nullable()->constrained('categorias')->nullOnDelete();
            $table->foreignId('id_unidad')->constrained('unidades_medida');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->boolean('es_inventariable')->default(true);
            $table->boolean('es_receta')->default(false);
            $table->decimal('tasa_iva', 5, 4)->default(0.1600);
            $table->decimal('tasa_ieps', 5, 4)->default(0.0000);
            $table->boolean('es_activo')->default(true);
            $table->timestamps();

            $table->index(['id_business', 'nombre'], 'ix_prod_business_nombre');
            $table->index('id_categoria', 'ix_prod_categoria');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
