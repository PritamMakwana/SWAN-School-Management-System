<?php

namespace Modules\Parent\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\TutorProposalCreated;
use App\Models\User;
use CodeHunger\SendFcmNotification\Facade\FcmNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Modules\Parent\Entities\ParentKids;
use Modules\Parent\Entities\TutorProposal;
use Modules\Parent\Entities\TutorProposalKid;


class ParentController extends Controller
{
    /**
     * parent add stadent details
     * @method POST /api/parent/add-student-details
     * @param Request $request
     * @return JSON
     */

    public function addStudentDetails(Request $request)
    {
        try {
            $request->validate([
                'student_name' => 'required|string|max:255',
                'division_id' => 'required|exists:divisions,id',
            ]);

            $data = [
                'student_name' => $request->student_name,
                'division_id' => $request->division_id,
                'user_id' => Auth::id(),

            ];
            ParentKids::create($data);
            $allParentKids = ParentKids::get();
            $return = ['data' => ['parents_kids' => $data, 'all_parent_kids' => $allParentKids, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Update student details.
     * @method POST /api/parent/update-student-details
     * @param Request $request
     * @return JSON
     */
    public function updateStudentDetails(Request $request)
    {
        try {
            $request->validate([
                'parent_kid_id' => 'required|exists:parent_kids,id',
                'student_name' => 'required|string|max:255',
                'division_id' => 'required|exists:divisions,id',
            ]);

            $parentkid = ParentKids::findOrFail($request->parent_kid_id);

            $parentkid->update([
                'student_name' => $request->student_name,
                'division_id' => $request->division_id,
            ]);

            $allParentKids = ParentKids::get();
            $return = [
                'data' => [
                    'updated_parent_kid' => $parentkid,
                    'all_parent_kids' => $allParentKids,
                    'status' => 'success'
                ],
                'type' => 'success'
            ];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = [
                'data' => [],
                'type' => 'error',
                'errorMessage' => $e->getMessage()
            ];
            return responseMessage($return);
        }
    }

    /**
     * parent student details delete
     * @method GET /api/parent/remove-student-details/{id}
     * @param int $id
     * @return JSON
     */
    public function removeStudentDetails($id)
    {
        try {
            $parentkid = ParentKids::findOrFail($id);
            $parentkid->delete();
            $allParentKids = ParentKids::get();
            $return = ['data' => ['all_parent_kids' => $allParentKids, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * parent insert tutor proposal.
     * @method POST
     * @url /api/parent/tutor-proposals
     * @param Request $request
     * @return JSON
     */
    public function tutorProposals(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'tutor_id' => 'required|exists:users,id',
                'student_ids' => 'required|string',
            ]);
            $user_id = Auth::id();

            $tutorProposal = TutorProposal::create([
                'tutor_id' => $validatedData['tutor_id'],
                'parent_id' => $user_id,
                'status' => 'request_to_hire',
            ]);

            $studentIds = explode(',', $validatedData['student_ids']);

            foreach ($studentIds as $studentId) {
                TutorProposalKid::create([
                    'tutor_proposal_id' => $tutorProposal->id,
                    'parent_kid_id' => $studentId,
                ]);
            }

            $tutor = User::find($validatedData['tutor_id']);
            $parent = User::find($user_id);
            $students = ParentKids::whereIn('id', $studentIds)->get();

            $title = 'Hire Request';
            $description = $parent->name .' '.'has sent you hire request';
            
            FcmNotification::sendNotification(notificationParameter($title, $description, $tutor->userDetails->firebase_token,$user_id, $tutor->userDetails->user_id));

            Mail::to($tutor->email)->send(new TutorProposalCreated($tutor, $parent, $students));

            $return = ['data' => ['message' => 'Tutor Proposal created successfully', 'tutor_proposal' => $tutorProposal, 'student_ids' => $validatedData['student_ids'], 'status' => 'success'], 'type' => 'success'];

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }



    /**
     * Get children associated with a tutor based on tutor ID.
     * @method POST /api/parent/get-children-by-tutor-id
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     *
     */

    public function getChildrenByTutorId(Request $request)
    {
        try {
            $tutorProposalsStatusWise = TutorProposal::where('tutor_id', $request->tutor_id)
                ->where('status', 'approve_by_parent')
                ->with(['tutor', 'tutor.userDetails', 'tutor.tutorClasses', 'tutor.tutorSubjects', 'tutor.tutorSubjects.subject', 'tutor.tutorClasses.division', 'parent', 'parent.userDetails', 'parent.parentKids.divisions', 'studentTutorWeeklyRoutine', 'parent.parentExam', 'parent.parentKid', 'parent.parentExamStudentSubjectMarkings'])
                ->get();

            $data = [
                'data' => $tutorProposalsStatusWise,

            ];
            return responseMessage(['data' => $data, 'type' => 'success']);
        } catch (Exception $e) {
            return responseMessage(['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()]);
        }
    }
}
