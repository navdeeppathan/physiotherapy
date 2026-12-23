<?php

namespace App\Http\Middleware;

use App\Services\AdminPermissionService;
use Closure;
use Illuminate\Http\Request;

class AdminPermissionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('admin.login');
        }

        if ($user->role === 'admin') {
            return $next($request);
        }

        $resolved = AdminPermissionService::resolveRouteTabAndAction($request);
        if ($resolved === null) {
            return $next($request);
        }

        [$tabKey, $action] = $resolved;

        if (!$user->hasTabPermission($tabKey, $action)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You do not have ' . $action . ' permission for this section.',
                ], 403);
            }

            // If user hits /admin/dashboard without dashboard permission, redirect to their first allowed tab
            $routeName = $request->route()?->getName();
            if ($routeName === 'admin.dashboard') {
                $firstUrl = AdminPermissionService::firstAllowedUrl($user);
                if ($firstUrl !== route('admin.dashboard')) {
                    return redirect($firstUrl);
                }
            }

            abort(403, 'You do not have ' . $action . ' permission for ' . (AdminPermissionService::TABS[$tabKey]['label'] ?? $tabKey) . '.');
        }

        return $next($request);
    }
}
