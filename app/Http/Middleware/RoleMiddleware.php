<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Modules\Role\Entities\RoleModel;

class RoleMiddleware
{

    public function handle($request, Closure $next)
    {
        //check if user have any role assigned

        if (!Auth::user()->role_id) {
            abort(404);
        }

        //if user have role, get role details from the table
        $roles = RoleModel::where('role_id', Auth::user()->role_id)->get();
        $permissions = [];
        foreach ($roles as $items) {
            $permissions[] = $items['route_name'];
        }
        //check if role have permission to that specific route
        $deleteAdmitCardRoutes = ['certificate.a.destroy', 'certificate.b.destroy', 'certificate.c.destroy'];
        if (in_array($request->route()->getName(), $deleteAdmitCardRoutes)) {
            return $next($request);
        }
        if (!in_array($request->route()->getName(), $permissions)) {
            abort(404);
        }
        return $next($request);
    }
}
