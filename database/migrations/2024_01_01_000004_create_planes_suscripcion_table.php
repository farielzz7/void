<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planes_suscripcion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->decimal('precio', 10, 2);
            $table->char('moneda', 3)->default('MXN');
            $table->integer('duracion_dias');
            $table->integer('limite_sucursales')->default(1);
            $table->integer('limite_cajas')->default(1);
            $table->integer('limite_usuarios')->default(2);
            $table->json('modulos_habilitados')->nullable(); // ["inventario_avanzado","kds","lotes_caducidad","mesas"]
            $table->boolean('es_activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planes_suscripcion');
    }
};
