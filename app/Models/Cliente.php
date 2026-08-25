<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToBusiness;

class Cliente extends Model
{
    use BelongsToBusiness;

    protected $table = 'clientes';

    public $timestamps = false;

    protected $fillable = [
        'id_business',
        'nombre',
        'telefono',
        'email',
        'rfc',
        'direccion',
        'limite_credito',
        'saldo_deudor_actual',
        'es_activo',
        'created_at',
    ];

    protected $casts = [
        'limite_credito'      => 'decimal:2',
        'saldo_deudor_actual' => 'decimal:2',
        'es_activo'           => 'boolean',
        'created_at'          => 'datetime',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_cliente');
    }

    public function abonos(): HasMany
    {
        return $this->hasMany(AbonoCreditoCliente::class, 'id_cliente');
    }
}
