<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suscripciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('id_plan')->constrained('planes_suscripcion');
            $table->foreignId('id_estado')->constrained('estados_suscripcion');
            $table->foreignId('id_origen_renovacion')->nullable()->constrained('origenes_renovacion')->nullOnDelete();
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_vencimiento');
            $table->dateTime('fecha_limite_gracia'); // fecha_vencimiento + 5 días
            $table->boolean('renovacion_automatica')->default(false);
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index('id_business', 'ix_subs_business');
            $table->index('id_estado', 'ix_subs_estado');
            $table->index('fecha_vencimiento', 'ix_subs_vence');
            $table->index('fecha_limite_gracia', 'ix_subs_gracia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suscripciones');
    }
};
