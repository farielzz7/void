<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMovimientoInventario extends Model
{
    protected $table = 'tipos_movimiento_inventario';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'afecta_positivo',
    ];

    protected $casts = [
        'afecta_positivo' => 'boolean',
    ];

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_tipo_movimiento');
    }
}
