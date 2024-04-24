<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ValidateApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
      $Key = env('API_KEY_AUTH');
      $autentificarHeder = $request->header('Authorization');

       if (!$autentificarHeder) {
        return Response::json(['error' => 'Falta la autentificación'], 401);
       }
       $bearerToken = 'Bearer';
       $apiRequestKey = str_replace($bearerToken,'',$autentificarHeder);
        $apiRequestKey = trim($apiRequestKey);
       if ($apiRequestKey !== $Key) {
        return Response::json(['error' => 'Clave API no válida'], 401);
    }
        return $next($request);
    }
}
