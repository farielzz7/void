<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DispositivoPos extends Model
{
    protected $table = 'dispositivos_pos';

    public $timestamps = false;

    protected $fillable = [
        'id_sucursal',
        'id_caja',
        'dispositivo_uuid',
        'nombre',
        'tipo',
        'ultima_sincronizacion',
        'es_activo',
        'created_at',
    ];

    protected $casts = [
        'es_activo'              => 'boolean',
        'ultima_sincronizacion'  => 'datetime',
        'created_at'             => 'datetime',
    ];

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'id_caja');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(Sesion::class, 'id_dispositivo');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_dispositivo');
    }
}
