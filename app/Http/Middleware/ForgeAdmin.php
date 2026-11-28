<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgeAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('production') && !$request->isSecure()) {
            abort(403, 'HTTPS is required.');
        }
        $hash = config('forge.admin_hash');
        $allowed = $hash && hash_equals(config('forge.admin_user'), (string) $request->getUser())
            && Hash::check((string) $request->getPassword(), $hash);
        $response = $allowed ? $next($request) : response('Authentication required.', 401, [
            'WWW-Authenticate' => 'Basic realm="ForgeCMS Admin"',
        ]);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Content-Security-Policy', "default-src 'none'; script-src 'self'; connect-src 'self'; style-src 'self' 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
        return $response;
    }
}
