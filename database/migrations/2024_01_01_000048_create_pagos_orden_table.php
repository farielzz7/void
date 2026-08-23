<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos_orden', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_orden')->constrained('ordenes')->cascadeOnDelete();
            $table->foreignId('id_metodo_pago')->constrained('metodos_pago_pos');
            $table->decimal('monto', 12, 2);
            $table->decimal('monto_recibido', 12, 2); // Para calcular cambio en efectivo
            $table->decimal('cambio_entregado', 12, 2)->default(0.00);
            $table->string('referencia_voucher')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index('id_orden', 'ix_pago_orden');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos_orden');
    }
};
