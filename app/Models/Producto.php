<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\BelongsToBusiness;

class Producto extends Model
{
    use BelongsToBusiness;

    protected $table = 'productos';

    protected $fillable = [
        'id_business',
        'id_categoria',
        'id_unidad',
        'nombre',
        'descripcion',
        'es_inventariable',
        'es_receta',
        'tasa_iva',
        'tasa_ieps',
        'es_activo',
    ];

    protected $casts = [
        'es_inventariable' => 'boolean',
        'es_receta'        => 'boolean',
        'es_activo'        => 'boolean',
        'tasa_iva'         => 'decimal:4',
        'tasa_ieps'        => 'decimal:4',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function unidad(): BelongsTo
    {
        return $this->belongsTo(UnidadMedida::class, 'id_unidad');
    }

    public function variantes(): HasMany
    {
        return $this->hasMany(VarianteProducto::class, 'id_producto');
    }

    public function gruposModificadores(): BelongsToMany
    {
        return $this->belongsToMany(
            GrupoModificador::class,
            'producto_grupo_modificador',
            'id_producto',
            'id_grupo'
        );
    }

    /** Insumos que componen la receta de este producto */
    public function recetaInsumos(): HasMany
    {
        return $this->hasMany(RecetaInsumo::class, 'id_producto_elaborado');
    }
}
