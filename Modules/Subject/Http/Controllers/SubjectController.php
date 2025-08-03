<?php

namespace Modules\Subject\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\Subject\Entities\Subject;

class SubjectController extends Controller
{

    /**
     * get data of subject
     * @method GET api/subject/get
     * @return JSON
     */

    public function get()
    {
        try {
            $subject = Subject::all();
            $return = ['data' => ['subjects' => $subject, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

}
