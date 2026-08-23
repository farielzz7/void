<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estados_suscripcion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // 'activa', 'periodo_gracia', 'limitada', 'cancelada', 'inactiva'
            $table->boolean('permite_operar')->default(true);
            $table->boolean('permite_solo_lectura')->default(false);
            $table->text('descripcion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estados_suscripcion');
    }
};
