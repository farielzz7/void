<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Caja extends Model
{
    protected $table = 'cajas';

    public $timestamps = false;

    protected $fillable = [
        'id_sucursal',
        'nombre',
        'es_activa',
    ];

    protected $casts = [
        'es_activa' => 'boolean',
    ];

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function turnos(): HasMany
    {
        return $this->hasMany(TurnoCaja::class, 'id_caja');
    }

    /** Turno actualmente abierto */
    public function turnoActivo(): HasOne
    {
        return $this->hasOne(TurnoCaja::class, 'id_caja')->where('estado', 'abierto');
    }

    public function dispositivos(): HasMany
    {
        return $this->hasMany(DispositivoPos::class, 'id_caja');
    }

    public function seriesFolio(): HasMany
    {
        return $this->hasMany(SerieFolio::class, 'id_caja');
    }
}
