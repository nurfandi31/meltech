<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AstaSignature
{
    /**
     * Sematkan tanda tangan pengembang pada header respons.
     * Tidak mengubah tampilan maupun isi aplikasi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response->headers->has('X-Crafted-By') && config('asta.creator.name')) {
            $response->headers->set('X-Crafted-By', config('asta.creator.name'));
            $response->headers->set('X-Asta-Seal', config('asta.creator.monogram'));
        }

        return $response;
    }
}
