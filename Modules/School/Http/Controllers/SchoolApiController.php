<?php

namespace Modules\School\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Modules\School\Entities\School;

class SchoolApiController extends Controller
{
    /**
     * Get School Data
     *
     * @return Renderable
     * @param \Illuminate\Http\Request $request
     * @method POST /api/school/get
     */
    public function getSchoolData(Request $request)
    {
        try {
            $school = School::where('city', 'like', '%' . $request->city . '%')->get();
            $return = ['data' => ['school' => $school, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Get Recent 5 Schools
     *
     * @method GET /api/school/recent
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRecentSchools()
    {
        try {
            $schools = School::orderBy('created_at', 'desc')->take(5)->get();
            $return = ['data' => ['schools' => $schools, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
