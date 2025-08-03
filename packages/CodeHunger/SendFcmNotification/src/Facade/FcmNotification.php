<?php

namespace CodeHunger\SendFcmNotification\Facade;

use Illuminate\Support\Facades\Facade;

class FcmNotification extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'fcmnotification';
    }
}
