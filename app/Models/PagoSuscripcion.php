<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PagoSuscripcion extends Model
{
    protected $table = 'pagos_suscripcion';

    public $timestamps = false;

    protected $fillable = [
        'id_suscripcion',
        'id_metodo_pago',
        'monto',
        'moneda',
        'estado',
        'referencia_pasarela',
        'fecha_pago',
        'created_at',
    ];

    protected $casts = [
        'monto'      => 'decimal:2',
        'fecha_pago' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function suscripcion(): BelongsTo
    {
        return $this->belongsTo(Suscripcion::class, 'id_suscripcion');
    }

    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPagoSaas::class, 'id_metodo_pago');
    }

    public function factura(): HasOne
    {
        return $this->hasOne(FacturaSaas::class, 'id_pago_suscripcion');
    }
}
