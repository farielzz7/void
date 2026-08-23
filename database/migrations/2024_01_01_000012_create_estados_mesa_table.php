<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estados_mesa', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // 'libre', 'ocupada', 'en_cuenta', 'reservada'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estados_mesa');
    }
};
