<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockSucursal extends Model
{
    protected $table = 'stock_sucursal';

    public $timestamps = false;

    protected $fillable = [
        'id_sucursal',
        'id_variante',
        'stock_actual',
        'stock_minimo',
        'stock_maximo',
    ];

    protected $casts = [
        'stock_actual'  => 'decimal:4',
        'stock_minimo'  => 'decimal:4',
        'stock_maximo'  => 'decimal:4',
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
