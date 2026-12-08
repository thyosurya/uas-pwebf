<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminOrOperator
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses panel pengelola.');
        }

        if (! $request->user()->isAdminOrOperator()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk pengelola atau operator TransLoka.');
        }

        return $next($request);
    }
}
