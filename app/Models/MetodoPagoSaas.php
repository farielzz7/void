<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodoPagoSaas extends Model
{
    protected $table = 'metodos_pago_saas';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoSuscripcion::class, 'id_metodo_pago');
    }
}
