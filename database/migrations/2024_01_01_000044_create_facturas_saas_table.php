<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas_saas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pago_suscripcion')->constrained('pagos_suscripcion')->cascadeOnDelete();
            $table->string('uuid_fiscal')->nullable()->unique(); // Folio Fiscal SAT
            $table->string('rfc_emisor')->nullable();
            $table->string('rfc_receptor')->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('iva', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->string('url_pdf')->nullable();
            $table->string('url_xml')->nullable();
            $table->timestamp('fecha_timbrado')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas_saas');
    }
};
