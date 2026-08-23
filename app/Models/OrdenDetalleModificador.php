<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenDetalleModificador extends Model
{
    protected $table = 'orden_detalle_modificadores';

    public $timestamps = false;

    protected $fillable = [
        'id_orden_detalle',
        'id_opcion_modificador',
        'precio_cobrado',
    ];

    protected $casts = [
        'precio_cobrado' => 'decimal:2',
    ];

    public function ordenDetalle(): BelongsTo
    {
        return $this->belongsTo(OrdenDetalle::class, 'id_orden_detalle');
    }

    public function opcionModificador(): BelongsTo
    {
        return $this->belongsTo(OpcionModificador::class, 'id_opcion_modificador');
    }
}
