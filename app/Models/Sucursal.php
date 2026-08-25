<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToBusiness;

class Sucursal extends Model
{
    use BelongsToBusiness;

    protected $table = 'sucursales';

    protected $fillable = [
        'id_business',
        'nombre',
        'direccion',
        'telefono',
        'es_matriz',
        'es_activa',
    ];

    protected $casts = [
        'es_matriz' => 'boolean',
        'es_activa' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_sucursal');
    }

    public function cajas(): HasMany
    {
        return $this->hasMany(Caja::class, 'id_sucursal');
    }

    public function dispositivosPos(): HasMany
    {
        return $this->hasMany(DispositivoPos::class, 'id_sucursal');
    }

    public function stockSucursal(): HasMany
    {
        return $this->hasMany(StockSucursal::class, 'id_sucursal');
    }

    public function lotesCaducidad(): HasMany
    {
        return $this->hasMany(LoteCaducidad::class, 'id_sucursal');
    }

    public function preciosSucursal(): HasMany
    {
        return $this->hasMany(PrecioSucursal::class, 'id_sucursal');
    }

    public function mesas(): HasMany
    {
        return $this->hasMany(MesaArea::class, 'id_sucursal');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_sucursal');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_sucursal');
    }

    public function ordenesCcompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_sucursal');
    }

    public function seriesFolio(): HasMany
    {
        return $this->hasMany(SerieFolio::class, 'id_sucursal');
    }

    public function abonosCreditoCliente(): HasMany
    {
        return $this->hasMany(AbonoCreditoCliente::class, 'id_sucursal');
    }
}
