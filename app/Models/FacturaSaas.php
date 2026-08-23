<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacturaSaas extends Model
{
    protected $table = 'facturas_saas';

    public $timestamps = false;

    protected $fillable = [
        'id_pago_suscripcion',
        'uuid_fiscal',
        'rfc_emisor',
        'rfc_receptor',
        'subtotal',
        'iva',
        'total',
        'url_pdf',
        'url_xml',
        'fecha_timbrado',
    ];

    protected $casts = [
        'subtotal'       => 'decimal:2',
        'iva'            => 'decimal:2',
        'total'          => 'decimal:2',
        'fecha_timbrado' => 'datetime',
    ];

    public function pagoSuscripcion(): BelongsTo
    {
        return $this->belongsTo(PagoSuscripcion::class, 'id_pago_suscripcion');
    }
}
