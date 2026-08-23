<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MotivoCancelacion extends Model
{
    protected $table = 'motivos_cancelacion';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function cancelaciones(): HasMany
    {
        return $this->hasMany(CancelacionSuscripcion::class, 'id_motivo');
    }
}
