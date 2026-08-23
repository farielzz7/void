<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes_caducidad', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_variante')->constrained('variantes_producto')->cascadeOnDelete();
            $table->string('numero_lote');
            $table->date('fecha_caducidad');
            $table->decimal('stock_actual', 12, 4)->default(0.0000);
            $table->timestamp('created_at')->nullable();

            $table->index(['id_sucursal', 'id_variante', 'fecha_caducidad'], 'ix_lote_caducidad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes_caducidad');
    }
};
