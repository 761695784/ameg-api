<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $lang = $request->query('lang');

        $locale = in_array($lang, config('translation.locales'), true)
            ? $lang
            : config('translation.source_locale');

        app()->instance('content.locale', $locale);

        return $next($request);
    }
}
