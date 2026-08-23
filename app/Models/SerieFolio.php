<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SerieFolio extends Model
{
    protected $table = 'series_folio';

    public $timestamps = false;

    protected $fillable = [
        'id_sucursal',
        'id_caja',
        'prefijo',
        'consecutivo_actual',
    ];

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'id_caja');
    }

    /** Genera el siguiente folio e incrementa el consecutivo */
    public function siguienteFolio(): string
    {
        $this->increment('consecutivo_actual');
        return $this->prefijo . '-' . $this->consecutivo_actual;
    }
}
