<?php

namespace Modules\Parent\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Parent\Entities\ParentExam;

class ParentExamApiController extends Controller
{

    /**
     * Fetch all parent exams.
     * @method GET
     * @url /api/parent-exams/get
     */
    public function index()
    {
        try {
            $parentExam = ParentExam::where('user_id',Auth::user()->id)->get();
            $return = ['data' => ['parentExam' => $parentExam, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
    /**
     * @method POST
     * @url /api/parent-exams/create
     * @url /api/parent-exams/update
     * Create or update a parent exam.
     */
    public function createOrUpdate(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'nullable|exists:parent_exams,id',
                'name' => 'nullable|string|max:255',
                'total_number' => 'nullable|string|max:255',
            ]);

            if ($request->has('id')) {
                $parentExam = ParentExam::find($request->id);
                $parentExam->update($validated);
            } else {
                $validated['user_id'] = Auth::user()->id;
                $parentExam = ParentExam::create($validated);
            }

            $return = ['data' => ['parentExam' => $parentExam, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }



    /**
     * @method POST
     * @url /api/parent-exams/delete
     * Delete a parent exam.
     */
    public function delete(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:parent_exams,id',
            ]);

            $parentExam = ParentExam::find($request->id);
            $parentExam->delete();

            $data = ['message' => 'Deleted successfully'];

            $return = ['data' => ['parentExam' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
