<?php

namespace Modules\Parent\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Auth;
use Modules\Parent\Entities\ParentKids;
use Modules\Tutor\Entities\StudentTutorWeeklyRoutine;

class ParentStudentTutorWeeklyRoutineController extends Controller
{
    /**
     * Display a listing of all weekly routines for the parent's students.
     *
     * @method GET
     * @url /api/parent/weekly-routines
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $parentId = Auth::id();

            $routines = StudentTutorWeeklyRoutine::whereIn('student_id', ParentKids::where('user_id', $parentId)->pluck('id'))->with(['tutor.user', 'student'])->get();
            $return = ['data' => ['routines' => $routines, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
