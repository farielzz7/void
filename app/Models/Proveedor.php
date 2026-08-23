<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    public $timestamps = false;

    protected $fillable = [
        'id_business',
        'nombre',
        'razon_social',
        'rfc',
        'telefono',
        'email',
        'dias_credito',
        'es_activo',
        'created_at',
    ];

    protected $casts = [
        'es_activo'  => 'boolean',
        'created_at' => 'datetime',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function ordenesCompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_proveedor');
    }
}
