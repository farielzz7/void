<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoSuscripcion extends Model
{
    protected $table = 'estados_suscripcion';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'permite_operar',
        'permite_solo_lectura',
        'descripcion',
    ];

    protected $casts = [
        'permite_operar'       => 'boolean',
        'permite_solo_lectura' => 'boolean',
    ];

    public function suscripciones(): HasMany
    {
        return $this->hasMany(Suscripcion::class, 'id_estado');
    }
}
