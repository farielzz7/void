<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abonos_credito_cliente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_cliente')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('id_usuario')->constrained('users');
            $table->foreignId('id_sucursal')->constrained('sucursales');
            $table->decimal('monto', 12, 2);
            $table->decimal('saldo_anterior', 12, 2);
            $table->decimal('saldo_nuevo', 12, 2);
            $table->text('notas')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['id_cliente', 'created_at'], 'ix_abono_cliente_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abonos_credito_cliente');
    }
};
