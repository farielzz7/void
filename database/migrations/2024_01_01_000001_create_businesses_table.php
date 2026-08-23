<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('razon_social')->nullable();
            $table->string('rfc_tax_id')->nullable();
            $table->string('tipo_negocio'); // 'retail', 'restaurante', 'farmacia', 'servicios', 'mixto'
            $table->char('moneda', 3)->default('MXN');
            $table->json('configuracion_json')->nullable();
            $table->boolean('es_activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
