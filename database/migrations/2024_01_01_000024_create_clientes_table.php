<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->string('rfc')->nullable();
            $table->text('direccion')->nullable();
            $table->decimal('limite_credito', 12, 2)->default(0.00);
            $table->decimal('saldo_deudor_actual', 12, 2)->default(0.00);
            $table->boolean('es_activo')->default(true);
            $table->timestamp('created_at')->nullable();

            $table->index('id_business', 'ix_cliente_business');
            $table->index('telefono', 'ix_cliente_telefono');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
