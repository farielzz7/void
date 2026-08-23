<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrigenRenovacion extends Model
{
    protected $table = 'origenes_renovacion';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];

    public function suscripciones(): HasMany
    {
        return $this->hasMany(Suscripcion::class, 'id_origen_renovacion');
    }
}
