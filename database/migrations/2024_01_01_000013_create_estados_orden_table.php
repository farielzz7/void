<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estados_orden', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // 'abierta', 'en_cocina', 'completada', 'cancelada'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estados_orden');
    }
};
