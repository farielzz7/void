<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TurnoCaja extends Model
{
    protected $table = 'turnos_caja';

    public $timestamps = false;

    protected $fillable = [
        'id_caja',
        'id_usuario',
        'monto_apertura',
        'monto_cierre_declarado',
        'monto_cierre_calculado',
        'diferencia',
        'estado',
        'fecha_apertura',
        'fecha_cierre',
    ];

    protected $casts = [
        'monto_apertura'          => 'decimal:2',
        'monto_cierre_declarado'  => 'decimal:2',
        'monto_cierre_calculado'  => 'decimal:2',
        'diferencia'              => 'decimal:2',
        'fecha_apertura'          => 'datetime',
        'fecha_cierre'            => 'datetime',
    ];

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'id_caja');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_turno_caja');
    }

    public function estaAbierto(): bool
    {
        return $this->estado === 'abierto';
    }
}
