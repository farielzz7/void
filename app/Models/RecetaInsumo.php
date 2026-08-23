<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecetaInsumo extends Model
{
    protected $table = 'recetas_insumos';

    public $timestamps = false;

    protected $fillable = [
        'id_producto_elaborado',
        'id_variante_insumo',
        'cantidad_utilizada',
    ];

    protected $casts = [
        'cantidad_utilizada' => 'decimal:4',
    ];

    /** Producto final que se elabora con esta receta */
    public function productoElaborado(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto_elaborado');
    }

    /** Variante del insumo utilizado */
    public function varianteInsumo(): BelongsTo
    {
        return $this->belongsTo(VarianteProducto::class, 'id_variante_insumo');
    }
}
