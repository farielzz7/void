<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispositivos_pos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_caja')->nullable()->constrained('cajas')->nullOnDelete();
            $table->string('dispositivo_uuid')->unique('ux_dispositivo_uuid');
            $table->string('nombre')->nullable(); // 'Terminal Mostrador 1', 'Tablet Mesero 2'
            $table->string('tipo')->nullable(); // 'desktop', 'android', 'ios', 'web'
            $table->timestamp('ultima_sincronizacion')->nullable();
            $table->boolean('es_activo')->default(true);
            $table->timestamp('created_at')->nullable();

            $table->index('id_sucursal', 'ix_dispositivo_sucursal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispositivos_pos');
    }
};
