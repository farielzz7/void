<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoGrupoModificador extends Model
{
    protected $table = 'producto_grupo_modificador';

    public $timestamps = false;

    protected $fillable = [
        'id_producto',
        'id_grupo',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(GrupoModificador::class, 'id_grupo');
    }
}
