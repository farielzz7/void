<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToBusiness
{
    /**
     * Boot the trait to apply the global scope.
     */
    protected static function bootBelongsToBusiness()
    {
        // 1. Aplicar el Global Scope para filtrar siempre por el id_business del usuario
        static::addGlobalScope('business', function (Builder $builder) {
            // Solo aplicamos el filtro si hay un usuario autenticado
            if (auth()->check() && auth()->user()->id_business) {
                $builder->where($builder->getQuery()->from . '.id_business', auth()->user()->id_business);
            }
        });

        // 2. Automáticamente asignar el id_business al crear un nuevo registro
        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->id_business && empty($model->id_business)) {
                $model->id_business = auth()->user()->id_business;
            }
        });
    }
}
