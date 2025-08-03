<?php

namespace CodeHunger\Admin\Seller\Facade;

use Illuminate\Support\Facades\Facade;

class RazorPay extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'razorpayapi';
    }
}
