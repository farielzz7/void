<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    protected $table = 'businesses';

    protected $fillable = [
        'nombre',
        'razon_social',
        'rfc_tax_id',
        'tipo_negocio',
        'moneda',
        'configuracion_json',
        'es_activo',
    ];

    protected $casts = [
        'configuracion_json' => 'array',
        'es_activo'          => 'boolean',
    ];

    public function sucursales(): HasMany
    {
        return $this->hasMany(Sucursal::class, 'id_business');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_business');
    }

    public function suscripciones(): HasMany
    {
        return $this->hasMany(Suscripcion::class, 'id_business');
    }

    public function categorias(): HasMany
    {
        return $this->hasMany(Categoria::class, 'id_business');
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'id_business');
    }

    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'id_business');
    }

    public function proveedores(): HasMany
    {
        return $this->hasMany(Proveedor::class, 'id_business');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Orden::class, 'id_business');
    }

    public function gruposModificadores(): HasMany
    {
        return $this->hasMany(GrupoModificador::class, 'id_business');
    }

    public function ordenesCcompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_business');
    }
}
