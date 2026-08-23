<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'id_business',
        'id_sucursal',
        'nombre',
        'email',
        'password',
        'pin_acceso',
        'es_activo',
    ];

    protected $hidden = [
        'password',
        'pin_acceso',
    ];

    protected $casts = [
        'es_activo' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function sesiones(): HasMany
    {
        return $this->hasMany(Sesion::class, 'id_usuario');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'id_usuario', 'id_rol');
    }

    public function turnos(): HasMany
    {
        return $this->hasMany(TurnoCaja::class, 'id_usuario');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_usuario');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_usuario');
    }

    public function ordenesCcompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_usuario');
    }

    public function abonosCreditoCliente(): HasMany
    {
        return $this->hasMany(AbonoCreditoCliente::class, 'id_usuario');
    }
}
