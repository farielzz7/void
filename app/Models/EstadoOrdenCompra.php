<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoOrdenCompra extends Model
{
    protected $table = 'estados_orden_compra';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];

    public function ordenesCompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_estado');
    }
}
