<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAcessoApi
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        /*
        // Registra a URL e os dados que estão chegando
        \Log::info("API Acessada: " . $request->fullUrl(), [
            'metodo' => $request->method(),
            'ip'     => $request->ip(),
            'corpo'  => $request->all(),
        ]);
        */
        return $next($request);
    }
}
