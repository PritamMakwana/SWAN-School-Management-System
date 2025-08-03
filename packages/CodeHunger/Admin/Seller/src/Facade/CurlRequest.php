<?php

namespace CodeHunger\Admin\Seller\Facade;

use Illuminate\Support\Facades\Facade;

class CurlRequest extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'curlrequestsender';
    }
}
