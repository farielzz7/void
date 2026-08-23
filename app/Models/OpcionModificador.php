<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpcionModificador extends Model
{
    protected $table = 'opciones_modificador';

    public $timestamps = false;

    protected $fillable = [
        'id_grupo',
        'nombre',
        'precio_adicional',
    ];

    protected $casts = [
        'precio_adicional' => 'decimal:2',
    ];

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(GrupoModificador::class, 'id_grupo');
    }

    public function ordenDetalleModificadores(): HasMany
    {
        return $this->hasMany(OrdenDetalleModificador::class, 'id_opcion_modificador');
    }
}
