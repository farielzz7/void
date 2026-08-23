<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnidadMedida extends Model
{
    protected $table = 'unidades_medida';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'clave_sat',
        'abreviatura',
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'id_unidad');
    }
}
