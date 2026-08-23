<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CancelacionSuscripcion extends Model
{
    protected $table = 'cancelaciones_suscripcion';

    public $timestamps = false;

    protected $fillable = [
        'id_suscripcion',
        'id_motivo',
        'fecha_solicitud',
        'fecha_efectiva',
        'detalle',
        'actor',
        'created_at',
    ];

    protected $casts = [
        'fecha_solicitud' => 'datetime',
        'fecha_efectiva'  => 'datetime',
        'created_at'      => 'datetime',
    ];

    public function suscripcion(): BelongsTo
    {
        return $this->belongsTo(Suscripcion::class, 'id_suscripcion');
    }

    public function motivo(): BelongsTo
    {
        return $this->belongsTo(MotivoCancelacion::class, 'id_motivo');
    }
}
