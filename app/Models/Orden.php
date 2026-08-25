<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToBusiness;

class Orden extends Model
{
    use BelongsToBusiness;

    protected $table = 'ordenes';

    protected $fillable = [
        'id_business',
        'id_sucursal',
        'id_turno_caja',
        'id_dispositivo',
        'id_usuario',
        'id_cliente',
        'id_mesa',
        'id_estado',
        'folio',
        'tipo_servicio',
        'subtotal',
        'descuento',
        'impuestos',
        'propina',
        'total',
        'uuid_local',
        'sincronizado',
    ];

    protected $casts = [
        'subtotal'      => 'decimal:2',
        'descuento'     => 'decimal:2',
        'impuestos'     => 'decimal:2',
        'propina'       => 'decimal:2',
        'total'         => 'decimal:2',
        'sincronizado'  => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function turnoCaja(): BelongsTo
    {
        return $this->belongsTo(TurnoCaja::class, 'id_turno_caja');
    }

    public function dispositivo(): BelongsTo
    {
        return $this->belongsTo(DispositivoPos::class, 'id_dispositivo');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(MesaArea::class, 'id_mesa');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoOrden::class, 'id_estado');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(OrdenDetalle::class, 'id_orden');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoOrden::class, 'id_orden');
    }
}
