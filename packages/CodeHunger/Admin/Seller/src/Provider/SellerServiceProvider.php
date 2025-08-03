<?php

namespace CodeHunger\Admin\Seller\Provider;

use Illuminate\Support\ServiceProvider;
use CodeHunger\Admin\Seller\Utility\CurlRequestSender;
use CodeHunger\Admin\Seller\Utility\RazorPayApi;

class SellerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(base_path('packages/CodeHunger/Admin/Seller/src/Database/Migrations'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Seller/src/Routes/api.php'));
        $this->loadRoutesFrom(base_path('packages/CodeHunger/Admin/Seller/src/Routes/web.php'));
        $this->loadViewsFrom(base_path('packages/CodeHunger/Admin/Seller/src/Resources/views'), 'dashboard');

        $this->app->bind('curlrequestsender', function () {
            return new CurlRequestSender();
        });
        $this->app->bind('razorpayapi', function () {
            return new RazorPayApi();
        });
    }

    public function register()
    {
    }
}
