<?php

namespace Modules\Parent\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Modules\Parent\Entities\ParentExamsStudentsSubjectsMarking;

class ParentExamsStudentsSubjectsMarkingController extends Controller
{
    /**
     * @method GET
     * @url /api/parent-exams-students-subjects-marking/get
     *
     * Get all parent exams students subjects markings.
     */
    public function index()
    {
        try {
            $data = ParentExamsStudentsSubjectsMarking::with(['parentExam', 'parentKid'])->get();

            $return = ['data' => ['parent_exams_students_subjects_marking' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * @method POST
     * @url /api/parent-exams-students-subjects-marking/store
     *
     * Store or update parent exams students subjects markings.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'nullable|exists:parent_exams_students_subjects_markings,id',
                'parent_exam_id' => 'required|exists:parent_exams,id',
                'parent_kids_id' => 'required|exists:parent_kids,id',
                'subject_name'   => 'nullable|string',
                'number'         => 'nullable|numeric',
            ]);
            if ($request->has('id')) {
                $record = ParentExamsStudentsSubjectsMarking::find($request->id);
                $record->update($validated);
            } else {
                $record = ParentExamsStudentsSubjectsMarking::create($validated);
            }
            $return = ['data' => ['parent_exams_students_subjects_marking' => $record->load(['parentExam', 'parentKid']), 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * @method POST
     * @url /api/parent-exams-students-subjects-marking/update
     *
     * Update a specific parent exam student subject and marking.
     */
    public function update(Request $request)
    {
        return $this->store($request);
    }


    /**
     * @method POST
     * @url /api/parent-exams-students-subjects-marking/search
     *
     * Search for a specific parent exam student subject marking by ID.
     */
    public function search(Request $request)
    {
        try {
            $record = ParentExamsStudentsSubjectsMarking::with(['parentExam', 'parentKid'])->find($request->id);

            if (!$record) {
                $return = [
                    'data' => [],
                    'type' => 'error',
                    'errorMessage' => 'Record not found.',
                ];
                return responseMessage($return);
            }
            $return = ['data' => ['parent_exams_students_subjects_marking' => $record->load(['parentExam', 'parentKid']), 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
