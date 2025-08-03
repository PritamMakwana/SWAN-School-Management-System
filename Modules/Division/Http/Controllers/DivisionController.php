<?php

namespace Modules\Division\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Division\Entities\Division;
use Illuminate\Http\Response;
use Exception;


class DivisionController extends Controller
{
    /**
     * Show all Divisions
     * @method GET /api/divisiont/get
     * @return JSON
     */

    public function get()
    {
        try {
            $division = Division::all();
            $return = ['data' => ['division' => $division, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

}
