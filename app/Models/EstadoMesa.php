<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoMesa extends Model
{
    protected $table = 'estados_mesa';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];

    public function mesas(): HasMany
    {
        return $this->hasMany(MesaArea::class, 'id_estado');
    }
}
