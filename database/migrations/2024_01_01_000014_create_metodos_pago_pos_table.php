<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metodos_pago_pos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // 'efectivo', 'tarjeta_debito', 'tarjeta_credito', 'transferencia', 'credito_fiar'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metodos_pago_pos');
    }
};
