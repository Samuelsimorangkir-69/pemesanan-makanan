<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check() || ! auth()->user()->isPelanggan()) {
            abort(403, 'Akses ditolak. Hanya pelanggan yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}
