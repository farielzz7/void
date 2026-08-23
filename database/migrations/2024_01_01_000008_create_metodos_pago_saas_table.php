<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metodos_pago_saas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // 'tarjeta_credito', 'transferencia_spei', 'oxxo'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metodos_pago_saas');
    }
};
