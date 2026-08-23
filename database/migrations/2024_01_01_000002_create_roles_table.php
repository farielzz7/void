<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('clave_rol')->unique(); // 'superadmin', 'dueno', 'gerente', 'cajero', 'mesero', 'cocina'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
