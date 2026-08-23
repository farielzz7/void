<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sesion extends Model
{
    protected $table = 'sesiones';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_dispositivo',
        'token',
        'ip',
        'navegador',
        'sistema_operativo',
        'fecha_inicio',
        'fecha_expiracion',
    ];

    protected $hidden = [
        'token',
    ];

    protected $casts = [
        'fecha_inicio'      => 'datetime',
        'fecha_expiracion'  => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function dispositivo(): BelongsTo
    {
        return $this->belongsTo(DispositivoPos::class, 'id_dispositivo');
    }
}
