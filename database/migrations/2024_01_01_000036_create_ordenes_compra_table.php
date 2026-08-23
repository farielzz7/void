<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_proveedor')->constrained('proveedores');
            $table->foreignId('id_estado')->constrained('estados_orden_compra');
            $table->foreignId('id_usuario')->constrained('users');
            $table->string('folio');
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->decimal('impuestos', 12, 2)->default(0.00);
            $table->decimal('total', 12, 2)->default(0.00);
            $table->date('fecha_esperada')->nullable();
            $table->timestamp('fecha_recepcion')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->unique(['id_sucursal', 'folio'], 'ux_orden_compra_folio');
            $table->index('id_proveedor', 'ix_orden_compra_proveedor');
            $table->index('id_estado', 'ix_orden_compra_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_compra');
    }
};
