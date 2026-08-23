<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('series_folio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_caja')->nullable()->constrained('cajas')->nullOnDelete();
            $table->string('prefijo')->default('TIK'); // 'TIK', 'FAC'
            $table->integer('consecutivo_actual')->default(0);

            $table->unique(['id_sucursal', 'id_caja', 'prefijo'], 'ux_serie_folio');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('series_folio');
    }
};
