<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenCompraDetalle extends Model
{
    protected $table = 'ordenes_compra_detalle';

    public $timestamps = false;

    protected $fillable = [
        'id_orden_compra',
        'id_variante',
        'cantidad_pedida',
        'cantidad_recibida',
        'precio_costo_unitario',
        'subtotal',
    ];

    protected $casts = [
        'cantidad_pedida'       => 'decimal:4',
        'cantidad_recibida'     => 'decimal:4',
        'precio_costo_unitario' => 'decimal:4',
        'subtotal'              => 'decimal:2',
    ];

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'id_orden_compra');
    }

    public function variante(): BelongsTo
    {
        return $this->belongsTo(VarianteProducto::class, 'id_variante');
    }
}
