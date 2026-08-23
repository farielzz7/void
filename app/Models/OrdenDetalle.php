<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenDetalle extends Model
{
    protected $table = 'orden_detalles';

    public $timestamps = false;

    protected $fillable = [
        'id_orden',
        'id_variante',
        'cantidad',
        'precio_costo_congelado',
        'precio_unitario_venta',
        'descuento',
        'subtotal',
        'notas',
    ];

    protected $casts = [
        'cantidad'               => 'decimal:4',
        'precio_costo_congelado' => 'decimal:4',
        'precio_unitario_venta'  => 'decimal:2',
        'descuento'              => 'decimal:2',
        'subtotal'               => 'decimal:2',
    ];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class, 'id_orden');
    }

    public function variante(): BelongsTo
    {
        return $this->belongsTo(VarianteProducto::class, 'id_variante');
    }

    public function modificadores(): HasMany
    {
        return $this->hasMany(OrdenDetalleModificador::class, 'id_orden_detalle');
    }
}
