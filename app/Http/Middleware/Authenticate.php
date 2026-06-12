<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            session()->flash('error', 'Você precisa estar logado para acessar esta página.');
            return route('login');
        }
    }
}
