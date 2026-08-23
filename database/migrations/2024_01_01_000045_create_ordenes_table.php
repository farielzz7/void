<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_business')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('id_sucursal')->constrained('sucursales')->cascadeOnDelete();
            $table->foreignId('id_turno_caja')->nullable()->constrained('turnos_caja')->nullOnDelete();
            $table->foreignId('id_dispositivo')->nullable()->constrained('dispositivos_pos')->nullOnDelete();
            $table->foreignId('id_usuario')->constrained('users');
            $table->foreignId('id_cliente')->nullable()->constrained('clientes')->nullOnDelete();
            $table->foreignId('id_mesa')->nullable()->constrained('mesas_areas')->nullOnDelete();
            $table->foreignId('id_estado')->constrained('estados_orden');
            $table->string('folio'); // Folio visible ticket (ej. 'TIK-1049')
            $table->string('tipo_servicio'); // 'mostrador', 'para_llevar', 'mesa', 'delivery'
            $table->decimal('subtotal', 12, 2);
            $table->decimal('descuento', 12, 2)->default(0.00);
            $table->decimal('impuestos', 12, 2);
            $table->decimal('propina', 12, 2)->default(0.00);
            $table->decimal('total', 12, 2);
            $table->string('uuid_local')->nullable()->unique(); // Generado en app/desktop antes de sincronizar
            $table->boolean('sincronizado')->default(true);
            $table->timestamps();

            $table->unique(['id_sucursal', 'folio'], 'ux_orden_folio');
            $table->index('uuid_local', 'ix_orden_uuid_local');
            // Reportes/dashboards y cortes por sucursal y rango de fecha (consulta diaria más común)
            $table->index(['id_sucursal', 'created_at'], 'ix_orden_sucursal_fecha');
            $table->index('id_turno_caja', 'ix_orden_turno');
            $table->index('id_cliente', 'ix_orden_cliente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes');
    }
};
