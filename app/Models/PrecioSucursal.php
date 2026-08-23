<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrecioSucursal extends Model
{
    protected $table = 'precios_sucursal';

    public $timestamps = false;

    protected $fillable = [
        'id_sucursal',
        'id_variante',
        'precio_venta',
        'vigente_desde',
        'created_at',
    ];

    protected $casts = [
        'precio_venta'   => 'decimal:4',
        'vigente_desde'  => 'datetime',
        'created_at'     => 'datetime',
    ];

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function variante(): BelongsTo
    {
        return $this->belongsTo(VarianteProducto::class, 'id_variante');
    }
}
