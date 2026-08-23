<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suscripcion_eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_suscripcion')->constrained('suscripciones')->cascadeOnDelete();
            $table->string('tipo_evento'); // 'creada', 'renovada', 'entra_en_gracia', 'limitada_por_mora', 'cancelada'
            $table->json('detalle')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['id_suscripcion', 'created_at'], 'ix_subs_evento_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripcion_eventos');
    }
};
