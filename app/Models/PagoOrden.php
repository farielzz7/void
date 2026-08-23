<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PagoOrden extends Model
{
    protected $table = 'pagos_orden';

    public $timestamps = false;

    protected $fillable = [
        'id_orden',
        'id_metodo_pago',
        'monto',
        'monto_recibido',
        'cambio_entregado',
        'referencia_voucher',
        'created_at',
    ];

    protected $casts = [
        'monto'            => 'decimal:2',
        'monto_recibido'   => 'decimal:2',
        'cambio_entregado' => 'decimal:2',
        'created_at'       => 'datetime',
    ];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Orden::class, 'id_orden');
    }

    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPagoPos::class, 'id_metodo_pago');
    }
}
