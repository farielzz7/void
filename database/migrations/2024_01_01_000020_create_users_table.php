<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('id_sucursal')->nullable()->constrained('sucursales')->nullOnDelete();
            $table->string('nombre');
            $table->string('email');
            $table->string('password');
            $table->string('pin_acceso')->nullable(); // Hash de PIN de 4-6 dígitos para cajeros
            $table->boolean('es_activo')->default(true);
            $table->timestamps();

            // Un mismo correo puede administrar más de un negocio en el SaaS
            $table->unique(['id_business', 'email'], 'ux_user_business_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
