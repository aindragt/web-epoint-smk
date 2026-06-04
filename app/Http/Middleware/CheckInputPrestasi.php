<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckInputPrestasi
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin', 'bk', 'guru'])) {
            abort(403, 'Anda tidak memiliki akses untuk input prestasi.');
        }

        return $next($request);
    }
}
