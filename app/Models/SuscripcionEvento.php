<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuscripcionEvento extends Model
{
    protected $table = 'suscripcion_eventos';

    public $timestamps = false;

    protected $fillable = [
        'id_suscripcion',
        'tipo_evento',
        'detalle',
        'created_at',
    ];

    protected $casts = [
        'detalle'    => 'array',
        'created_at' => 'datetime',
    ];

    public function suscripcion(): BelongsTo
    {
        return $this->belongsTo(Suscripcion::class, 'id_suscripcion');
    }
}
