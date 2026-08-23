<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $table = 'categorias';

    public $timestamps = false;

    protected $fillable = [
        'id_business',
        'id_padre',
        'nombre',
        'color_hex',
        'icono',
        'es_activa',
    ];

    protected $casts = [
        'es_activa' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    /** Categoría padre (auto-relación) */
    public function padre(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_padre');
    }

    /** Subcategorías hijas */
    public function hijas(): HasMany
    {
        return $this->hasMany(Categoria::class, 'id_padre');
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'id_categoria');
    }
}
