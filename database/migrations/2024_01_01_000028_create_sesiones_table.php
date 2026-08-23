<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_usuario')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_dispositivo')->nullable()->constrained('dispositivos_pos')->nullOnDelete();
            $table->string('token')->unique('ux_sesion_token');
            $table->string('ip')->nullable();
            $table->string('navegador')->nullable();
            $table->string('sistema_operativo')->nullable(); // 'Windows', 'Android', 'iOS', 'Web'
            $table->timestamp('fecha_inicio')->nullable();
            $table->timestamp('fecha_expiracion')->nullable();

            $table->index('id_usuario', 'ix_sesion_usuario');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones');
    }
};
