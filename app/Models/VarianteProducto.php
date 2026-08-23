<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VarianteProducto extends Model
{
    protected $table = 'variantes_producto';

    protected $fillable = [
        'id_producto',
        'nombre_variante',
        'sku',
        'codigo_barras',
        'precio_costo',
        'precio_venta',
    ];

    protected $casts = [
        'precio_costo' => 'decimal:4',
        'precio_venta' => 'decimal:4',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function preciosSucursal(): HasMany
    {
        return $this->hasMany(PrecioSucursal::class, 'id_variante');
    }

    public function stock(): HasMany
    {
        return $this->hasMany(StockSucursal::class, 'id_variante');
    }

    public function lotesCaducidad(): HasMany
    {
        return $this->hasMany(LoteCaducidad::class, 'id_variante');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_variante');
    }

    public function ordenDetalles(): HasMany
    {
        return $this->hasMany(OrdenDetalle::class, 'id_variante');
    }

    public function ordenesCompraDetalle(): HasMany
    {
        return $this->hasMany(OrdenCompraDetalle::class, 'id_variante');
    }

    /** Recetas donde esta variante es usada como insumo */
    public function usadaEnRecetas(): HasMany
    {
        return $this->hasMany(RecetaInsumo::class, 'id_variante_insumo');
    }
}
