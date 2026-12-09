<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureReportAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        abort_unless($user && ($user->isAdmin() || $user->isStudent()
            || ($user->isTeacher() && $user->hasPermission('reportes.generar'))), 403);

        return $next($request);
    }
}
