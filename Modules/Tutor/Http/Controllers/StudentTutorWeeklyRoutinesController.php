<?php

namespace Modules\Tutor\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Tutor\Entities\StudentTutorWeeklyRoutine;

class StudentTutorWeeklyRoutinesController extends Controller
{

    /**
     * Display a listing of all weekly routines.
     *
     * @method GET
     * @url /api/tutor/weekly-routines
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $routines = StudentTutorWeeklyRoutine::where('tutor_id', Auth::id())->with(['tutor.user', 'student'])->get();
            $return = ['data' => ['data' => $routines, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Store a new weekly routine.
     *
     * @method POST
     * @url /api/tutor/weekly-routines-add
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'student_id' => 'required|exists:parent_kids,id',
                'week' => 'nullable|string',
                'subjects' => 'nullable|string',
            ]);

            $routine = StudentTutorWeeklyRoutine::create([
                'tutor_id' => Auth::id(),
                'student_id' => $request->student_id,
                'week' => $request->week,
                'subjects' => $request->subjects,
            ]);


            $all = StudentTutorWeeklyRoutine::where('tutor_id',Auth::id())->get();

            $return = ['data' => ['data' => $routine, 'all_student_tutor_weekly_routine' => $all, 'status' => 'success'], 'type' => 'success'];

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }

    }

    /**
     * Update an existing weekly routine.
     *
     * @method POST
     * @url /api/tutor/weekly-routines-update
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        try {

            $request->validate([
                'id' => 'required|exists:student_tutor_weekly_routines,id',
                'student_id' => 'required|exists:parent_kids,id',
                'week' => 'nullable|string',
                'subjects' => 'nullable|string',
            ]);

            $routine = StudentTutorWeeklyRoutine::findOrFail($request->id);
            $routine->update([
                'student_id' => $request->student_id,
                'week' => $request->week,
                'subjects' => $request->subjects,
            ]);
            $return = ['data' => ['data' => $routine, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Delete a weekly routine.
     *
     * @method POST
     * @url /api/tutor/weekly-routines-delete
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        try {
            $routine = StudentTutorWeeklyRoutine::findOrFail($request->id);
            $routine->delete();
            $all = StudentTutorWeeklyRoutine::get();
            $return = ['data' => ['data' => 'delete successfully', 'all_student_tutor_weekly_routine' => $all, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

}
