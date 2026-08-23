<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbonoCreditoCliente extends Model
{
    protected $table = 'abonos_credito_cliente';

    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'id_usuario',
        'id_sucursal',
        'monto',
        'saldo_anterior',
        'saldo_nuevo',
        'notas',
        'created_at',
    ];

    protected $casts = [
        'monto'          => 'decimal:2',
        'saldo_anterior' => 'decimal:2',
        'saldo_nuevo'    => 'decimal:2',
        'created_at'     => 'datetime',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }
}
