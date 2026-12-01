<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionLocale = $request->session()->get('locale');

        $locale = in_array($sessionLocale, ['es', 'en'], true)
            ? $sessionLocale
            : ($request->getPreferredLanguage(['es', 'en']) ?? 'es');

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}