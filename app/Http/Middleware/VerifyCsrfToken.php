<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Los URIs que deberían estar excluidos de la verificación CSRF.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Puedes añadir rutas aquí si quieres excluirlas del token CSRF
    ];
}
