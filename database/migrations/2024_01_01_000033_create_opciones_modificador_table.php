<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opciones_modificador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_grupo')->constrained('grupos_modificadores')->cascadeOnDelete();
            $table->string('nombre'); // 'Deslactosada', 'Almendra', 'Extra Queso'
            $table->decimal('precio_adicional', 10, 2)->default(0.00);

            $table->index('id_grupo', 'ix_opcion_grupo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opciones_modificador');
    }
};
