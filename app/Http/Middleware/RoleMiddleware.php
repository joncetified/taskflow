<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $userRole = Auth::user()->role;

        // Ensure superadmin always has access
        if ($userRole === 'superadmin') {
            return $next($request);
        }

        // Static check if provided (e.g. middleware('role:admin,manager'))
        if (!empty($roles) && !in_array($userRole, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses (Static).');
        }

        // Dynamic Database check
        $routeName = $request->route()->getName();
        if ($routeName) {
            $menu = Menu::where('route', $routeName)->first();
            if ($menu) {
                $hasAccess = DB::table('role_menu')
                    ->where('role', $userRole)
                    ->where('menu_id', $menu->id)
                    ->exists();

                if (!$hasAccess) {
                    abort(403, 'Akses ke halaman ini dibatasi oleh hak akses Anda.');
                }
            }
        }

        return $next($request);
    }
}
