<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos_suscripcion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_suscripcion')->constrained('suscripciones')->cascadeOnDelete();
            $table->foreignId('id_metodo_pago')->constrained('metodos_pago_saas');
            $table->decimal('monto', 10, 2);
            $table->char('moneda', 3)->default('MXN');
            $table->string('estado'); // 'completado', 'pendiente', 'fallido', 'reembolsado'
            $table->string('referencia_pasarela')->nullable(); // ID de cargo Stripe/Openpay
            $table->timestamp('fecha_pago')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index('id_suscripcion', 'ix_pago_subs');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos_suscripcion');
    }
};
