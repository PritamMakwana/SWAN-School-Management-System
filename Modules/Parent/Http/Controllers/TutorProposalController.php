<?php

namespace Modules\Parent\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use CodeHunger\Admin\Seller\Entities\ParentTutorPaymentDetail;
use CodeHunger\SendFcmNotification\Facade\FcmNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Parent\Entities\ParentExamsStudentsSubjectsMarking;
use Modules\Parent\Entities\ParentKids;
use Modules\Parent\Entities\TutorProposal;
use Modules\Tutor\Entities\StudentTutorWeeklyRoutine;
use Modules\Tutor\Entities\TutorParentKidSession;

class TutorProposalController extends Controller
{

    /**
     * Update the status of a tutor proposal.
     *
     * @method POST
     * @url api/parent/tutor-proposals/update
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateTutorProposal(Request $request)
    {
        try {
            $request->validate([
                'tutor_id' => 'required|exists:users,id',
                'status' => 'required|in:request_to_hire,accepted_by_tutor,rejected_by_tutor,approve_by_parent',
            ]);


            if (Auth::user()->type != 'parent') {
                return response()->json(['message' => 'This is not Parent'], 404);
            }

            $tutorProposals = TutorProposal::where('parent_id', Auth::id())
                ->where('tutor_id', $request->tutor_id)
                ->get();

            if ($tutorProposals->isEmpty()) {
                return response()->json(['message' => 'No proposals found for the given tutor.'], 404);
            }

            $tutor = User::find($request->tutor_id);
            $parent = User::find(Auth::id());
            $statusMessage = '';
            switch ($request->status) {
                case 'request_to_hire':
                    $statusMessage = $parent->name . ' ' . 'has proposal is now requested for hire.';
                    break;
                case 'accepted_by_tutor':
                    $statusMessage =  $tutor->name . ' ' . 'has accepted the proposal.';
                    break;
                case 'rejected_by_tutor':
                    $statusMessage =  $tutor->name . ' ' . 'has rejected the proposal.';
                    break;
                case 'approve_by_parent':
                    $statusMessage = $parent->name . ' ' . 'has approved your request';
                    break;
            }
            $title = 'Proposal';
            $description = $statusMessage;
            FcmNotification::sendNotification(notificationParameter($title, $description, $tutor->userDetails->firebase_token,Auth::id(), $tutor->userDetails->user_id));

            foreach ($tutorProposals as $proposal) {
                $proposal->status = $request->status;
                $proposal->save();
            }

            $data = [
                'message' => 'Tutor proposal status updated successfully.',
                'data' => $tutorProposals,
            ];

            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
    /**
     * Retrieve tutor proposals by their status.
     *
     * @method POST
     * @url api/parent/tutor-proposals/status-wise-data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getParentTutorProposalsByStatus(Request $request)
    {
        try {
            $request->validate([
                'status' => 'required|in:request_to_hire,accepted_by_tutor,rejected_by_tutor,approve_by_parent',
            ]);

            if (Auth::user()->type != 'parent') {
                return response()->json(['message' => 'This is not Parent'], 404);
            }

            $tutorProposalsStatusWise = TutorProposal::where('parent_id', Auth::id())
                ->where('status', $request->status)
                ->with(['parent', 'parent.userDetails', 'parent.parentKids.divisions', 'tutor', 'tutor.userDetails', 'tutor.tutorClasses', 'tutor.tutorSubjects', 'tutor.tutorSubjects.subject', 'tutor.tutorClasses.division', 'tutor.userDetails.tutorDivisionCharges'])
                ->get();

            if ($tutorProposalsStatusWise->isEmpty()) {
                return response()->json(['message' => 'No proposals found for the specified status.'], 404);
            }
            $data = [
                'data' => $tutorProposalsStatusWise
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Unhire a tutor by deleting associated tutor proposals.
     *
     * @method POST /api/parent/tutor-proposals/unhire
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function unhireTutor(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'tutor_id' => 'required|exists:users,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $parentId = Auth::id();
            $parent = User::find($parentId);

            if (!$parent || $parent->type !== 'parent') {
                return response()->json(['message' => 'You are not authorized to perform this action.'], 403);
            }

            $tutorId = $request->tutor_id;
            $tutor = User::find($tutorId);

            if (!$tutor || $tutor->type !== 'tutor') {
                return response()->json(['message' => 'The selected user is not a tutor.'], 404);
            }

            $title = 'Unhired';
            $description = $parent->name .'  '.'has unhired you';
            FcmNotification::sendNotification(notificationParameter($title, $description, $tutor->userDetails->firebase_token,$parentId, $tutor->userDetails->user_id));

            $studentIds = ParentKids::where('user_id', $parentId)->pluck('id')->toArray();

            StudentTutorWeeklyRoutine::whereIn('student_id', $studentIds)
                ->where('tutor_id', $tutorId)
                ->delete();
            ParentExamsStudentsSubjectsMarking::whereIn('parent_kids_id', $studentIds)
                ->delete();
            TutorParentKidSession::whereIn('parent_kid_id', $studentIds)
                ->where('tutor_id', $tutorId)
                ->delete();
            $deletedProposals = TutorProposal::where('parent_id', $parentId)
                ->where('tutor_id', $tutorId)
                ->delete();
            ParentTutorPaymentDetail::where('parent_id', $parentId)
                ->where('tutor_id', $tutorId)
                ->delete();

            $data = [];
            if ($deletedProposals) {
                $data = [
                    'message' => 'Tutor proposal(s) successfully deleted.',
                    'deleted_count' => $deletedProposals,
                ];
            } else {
                $data = [
                    'message' => 'No proposals found for the given tutor and parent.',
                    'status' => 'error',
                ];
            }
            $return = ['data' => ['data' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
