<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\Adminkit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ApplyApplicationSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            App::setLocale(Adminkit::locale());
            date_default_timezone_set(Adminkit::timezone());
        } catch (Throwable) {
            // Settings are unavailable (for example before migrations); use framework defaults.
        }

        return $next($request);
    }
}
