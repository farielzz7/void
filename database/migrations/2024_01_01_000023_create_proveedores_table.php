<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('razon_social')->nullable();
            $table->string('rfc')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->integer('dias_credito')->default(0);
            $table->boolean('es_activo')->default(true);
            $table->timestamp('created_at')->nullable();

            $table->index('id_business', 'ix_proveedor_business');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
