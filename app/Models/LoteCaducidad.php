<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoteCaducidad extends Model
{
    protected $table = 'lotes_caducidad';

    public $timestamps = false;

    protected $fillable = [
        'id_sucursal',
        'id_variante',
        'numero_lote',
        'fecha_caducidad',
        'stock_actual',
        'created_at',
    ];

    protected $casts = [
        'fecha_caducidad' => 'date',
        'stock_actual'    => 'decimal:4',
        'created_at'      => 'datetime',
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
