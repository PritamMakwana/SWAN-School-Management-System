<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Modules\Role\Entities\RoleModel;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        Blade::if('haveaccess', function ($route) {
            if (is_array($route)) {
                $flag = false;
                foreach ($route as $singleRoute) {
                    $roleId = auth()->user()->role_id;
                    if (RoleModel::where([
                        'role_id' => $roleId,
                        'route_name' => $singleRoute,
                    ])->first()) {
                        $flag = true;
                    }
                    if ($flag) {
                        break;
                    }
                }
                return $flag;
            } else {
                $roleId = auth()->user()->role_id;
                if (RoleModel::where([
                    'role_id' => $roleId,
                    'route_name' => $route,
                ])->first()) {
                    return true;
                }
            }
        });
        Blade::if('ifmaster', function () {
            $roleId = auth()->user()->role_id;
            if (RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'group.index',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'unit.index',
            ])->first()) {
                return true;
            }
        });
        Blade::if('ifattendance', function () {
            $roleId = auth()->user()->role_id;
            if (RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'attendance.student',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'attendance.parade',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'attendance.dashboard.index',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'attendance.camp',
            ])->first()) {
                return true;
            }
        });
        Blade::if('ifcertificate', function () {
            $roleId = auth()->user()->role_id;
            if (RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'certificate.a.index',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'certificate.b.index',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'certificate.c.index',
            ])->first()) {
                return true;
            }
        });

        Blade::if('ifduplicatecertificate', function () {
            $roleId = auth()->user()->role_id;
            if (RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'duplicatecertificate.a.index',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'duplicatecertificate.b.index',
            ])->first() || RoleModel::where([
                'role_id' => $roleId,
                'route_name' => 'duplicatecertificate.c.index',
            ])->first()) {
                return true;
            }
        });
    }
}
