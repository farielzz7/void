<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Suscripcion extends Model
{
    protected $table = 'suscripciones';

    protected $fillable = [
        'id_business',
        'id_plan',
        'id_estado',
        'id_origen_renovacion',
        'fecha_inicio',
        'fecha_vencimiento',
        'fecha_limite_gracia',
        'renovacion_automatica',
        'notas',
    ];

    protected $casts = [
        'fecha_inicio'          => 'datetime',
        'fecha_vencimiento'     => 'datetime',
        'fecha_limite_gracia'   => 'datetime',
        'renovacion_automatica' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanSuscripcion::class, 'id_plan');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoSuscripcion::class, 'id_estado');
    }

    public function origenRenovacion(): BelongsTo
    {
        return $this->belongsTo(OrigenRenovacion::class, 'id_origen_renovacion');
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(SuscripcionEvento::class, 'id_suscripcion');
    }

    public function cancelaciones(): HasMany
    {
        return $this->hasMany(CancelacionSuscripcion::class, 'id_suscripcion');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoSuscripcion::class, 'id_suscripcion');
    }
}
