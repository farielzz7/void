<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanSuscripcion extends Model
{
    protected $table = 'planes_suscripcion';

    protected $fillable = [
        'nombre',
        'precio',
        'moneda',
        'duracion_dias',
        'limite_sucursales',
        'limite_cajas',
        'limite_usuarios',
        'modulos_habilitados',
        'es_activo',
    ];

    protected $casts = [
        'modulos_habilitados' => 'array',
        'es_activo'           => 'boolean',
        'precio'              => 'decimal:2',
    ];

    public function suscripciones(): HasMany
    {
        return $this->hasMany(Suscripcion::class, 'id_plan');
    }
}
