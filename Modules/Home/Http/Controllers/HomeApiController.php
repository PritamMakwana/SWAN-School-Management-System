<?php

namespace Modules\Home\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Modules\Home\Entities\Feature;
use Modules\Home\Entities\HomeSlider;

class HomeApiController extends Controller
{
    /**
     * Get Home Data
     * 
     * @method GET /api/home/get
     * @return Response
     * 
     */
    public function getHomeData()
    {
        try {
            $features = Feature::get();
            $homeSliders = HomeSlider::get();
            $return = ['data' => ['features' => $features, 'home_sliders' => $homeSliders,  'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
