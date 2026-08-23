<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rol_permiso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_rol')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('id_permiso')->constrained('permisos')->cascadeOnDelete();

            $table->unique(['id_rol', 'id_permiso'], 'ux_rol_permiso');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rol_permiso');
    }
};
