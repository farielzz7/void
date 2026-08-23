<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MesaArea extends Model
{
    protected $table = 'mesas_areas';

    public $timestamps = false;

    protected $fillable = [
        'id_sucursal',
        'id_estado',
        'area',
        'nombre_identificador',
        'es_activa',
    ];

    protected $casts = [
        'es_activa' => 'boolean',
    ];

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoMesa::class, 'id_estado');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_mesa');
    }
}
