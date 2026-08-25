<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\BelongsToBusiness;

class OrdenCompra extends Model
{
    use BelongsToBusiness;

    protected $table = 'ordenes_compra';

    protected $fillable = [
        'id_business',
        'id_sucursal',
        'id_proveedor',
        'id_estado',
        'id_usuario',
        'folio',
        'subtotal',
        'impuestos',
        'total',
        'fecha_esperada',
        'fecha_recepcion',
        'notas',
    ];

    protected $casts = [
        'subtotal'        => 'decimal:2',
        'impuestos'       => 'decimal:2',
        'total'           => 'decimal:2',
        'fecha_esperada'  => 'date',
        'fecha_recepcion' => 'datetime',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoOrdenCompra::class, 'id_estado');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(OrdenCompraDetalle::class, 'id_orden_compra');
    }
}
