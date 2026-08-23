<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cancelaciones_suscripcion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_suscripcion')->constrained('suscripciones')->cascadeOnDelete();
            $table->foreignId('id_motivo')->nullable()->constrained('motivos_cancelacion')->nullOnDelete();
            $table->dateTime('fecha_solicitud');
            $table->dateTime('fecha_efectiva')->nullable();
            $table->text('detalle')->nullable();
            $table->string('actor')->nullable(); // 'cliente', 'soporte', 'sistema_mora'
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cancelaciones_suscripcion');
    }
};
