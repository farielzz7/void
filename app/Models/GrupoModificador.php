<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\BelongsToBusiness;

class GrupoModificador extends Model
{
    use BelongsToBusiness;

    protected $table = 'grupos_modificadores';

    public $timestamps = false;

    protected $fillable = [
        'id_business',
        'nombre',
        'es_obligatorio',
        'min_seleccion',
        'max_seleccion',
    ];

    protected $casts = [
        'es_obligatorio' => 'boolean',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'id_business');
    }

    public function opciones(): HasMany
    {
        return $this->hasMany(OpcionModificador::class, 'id_grupo');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(
            Producto::class,
            'producto_grupo_modificador',
            'id_grupo',
            'id_producto'
        );
    }
}
