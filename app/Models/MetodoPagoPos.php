<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodoPagoPos extends Model
{
    protected $table = 'metodos_pago_pos';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];

    public function pagosOrden(): HasMany
    {
        return $this->hasMany(PagoOrden::class, 'id_metodo_pago');
    }
}
