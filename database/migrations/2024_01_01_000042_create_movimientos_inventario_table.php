<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_variante')->constrained('variantes_producto')->cascadeOnDelete();
            $table->foreignId('id_tipo_movimiento')->constrained('tipos_movimiento_inventario');
            $table->foreignId('id_usuario')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('cantidad', 12, 4);
            $table->decimal('saldo_resultante', 12, 4);
            $table->string('referencia_origen')->nullable(); // ID Venta, ID Orden de Compra o Folio Traspaso
            $table->text('motivo')->nullable();
            $table->timestamp('created_at')->nullable();

            // Consulta más frecuente del sistema: kardex por sucursal+variante ordenado por fecha
            $table->index(['id_sucursal', 'id_variante', 'created_at'], 'ix_kardex');
            $table->index('id_tipo_movimiento', 'ix_movimiento_tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
