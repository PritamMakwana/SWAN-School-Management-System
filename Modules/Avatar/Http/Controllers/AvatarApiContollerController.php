<?php

namespace Modules\Avatar\Http\Controllers;

use Exception;
use Modules\Avatar\Entities\Avatar;
use App\Http\Controllers\Controller;


class AvatarApiContollerController extends Controller
{
    /**
     * Get Video Data
     *
     * @return Renderable
     * @method GET/api/avatar/get
     */
    public function getAvatarData()
    {
        try {
            $avatars = Avatar::get();
            $return = ['data' => ['avatars' => $avatars, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

}
