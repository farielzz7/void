<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoOrden extends Model
{
    protected $table = 'estados_orden';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_estado');
    }
}
