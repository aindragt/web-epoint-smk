<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminBkAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::user()->hasAnyRole(['superadmin', 'admin', 'bk'])) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
