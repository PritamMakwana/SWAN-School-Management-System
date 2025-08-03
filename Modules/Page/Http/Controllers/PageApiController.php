<?php

namespace Modules\Page\Http\Controllers;

use Exception;
use Modules\Page\Entities\Page;
use App\Http\Controllers\Controller;

class PageApiController extends Controller
{

    /**
     * Retrieve all page data.
     *
     * @return \Illuminate\Http\JsonResponse
     * @url api/config
     * @method GET
     */
    public function getPageData()
    {
        try {
            $page = Page::get();
            $return = ['data' => ['page' => $page, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
