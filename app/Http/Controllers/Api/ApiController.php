<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\Concerns\HasCrudOperations;

abstract class ApiController extends Controller
{
    use HasCrudOperations;

    /** Relaciones a cargar con eager loading en index (puede sobreescribirse). */
    protected array $with = [];
}
