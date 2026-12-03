<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Phân quyền theo vai trò: ->middleware('role:artisan') (GT 8.2.2, docs/02)
// Sai vai trò → 403 và ghi forbidden_access
class EnsureRole
{
    public function __construct(private ActivityLogger $logger) {}

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            $this->logger->log('forbidden_access', null, [
                'required' => $roles,
                'path' => $request->path(),
                'method' => $request->method(),
            ], $user);

            abort(403, 'Bạn không có quyền truy cập khu vực này.');
        }

        return $next($request);
    }
}
