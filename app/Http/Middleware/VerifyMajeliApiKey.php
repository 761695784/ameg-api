<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protège la route du formulaire Majeli Connect.
 *
 * Seul le serveur Next.js de majeliconnect.com connaît la clé : il l'envoie
 * dans l'en-tête X-Majeli-Key. La clé n'est jamais exposée dans le navigateur.
 */
class VerifyMajeliApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('majeli.api_key');

        // Sans clé configurée (ou clé trop courte), la route reste fermée.
        if (strlen($expected) < 32) {
            Log::error('MAJELI_API_KEY absente ou trop courte (32 caractères minimum) : route Majeli fermée.');

            return response()->json(['message' => 'Service non configuré.'], 503);
        }

        $provided = (string) $request->header('X-Majeli-Key', '');

        if (! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Non autorisé.'], 401);
        }

        return $next($request);
    }
}
