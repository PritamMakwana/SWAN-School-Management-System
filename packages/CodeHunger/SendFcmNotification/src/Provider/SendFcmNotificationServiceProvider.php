<?php

namespace CodeHunger\SendFcmNotification\Provider;

use CodeHunger\SendFcmNotification\Utility\SendFcmNotificationHelper;
use Illuminate\Support\ServiceProvider;

class SendFcmNotificationServiceProvider extends ServiceProvider
{
    public function boot()
    {

        $this->app->bind('fcmnotification', function () {
            return new SendFcmNotificationHelper();
        });
    }

    public function register() {}
}

