<?php

namespace Modules\Tutor\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use CodeHunger\SendFcmNotification\Facade\FcmNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Parent\Entities\ParentExamsStudentsSubjectsMarking;
use Modules\Parent\Entities\ParentKids;
use Modules\Parent\Entities\TutorProposal;
use Modules\Parent\Entities\TutorProposalKid;
use Modules\Tutor\Entities\StudentTutorWeeklyRoutine;
use Modules\Tutor\Entities\TutorParentKidSession;

class TutorInvitationController extends Controller
{

    /**
     * Receivednvitation By tutor.
     *
     * @return Renderable
     * @method GET
     * @url /api/tutor/received-invitation
     */
    public function getReceivedInvitation()
    {
        try {
            $tutor_id = Auth::id();

            $tutor = User::find($tutor_id);
            if (!$tutor) {
                return response()->json(['message' => 'Tutor not found'], 404);
            }
            if ($tutor->type != 'tutor') {
                return response()->json(['message' => 'This is not Tutor'], 404);
            }

            $tutorProposals = TutorProposal::where('tutor_id', $tutor_id)->where('status', 'request_to_hire')->get();

            $response = $tutorProposals->map(function ($proposal) {
                $kids = TutorProposalKid::where('tutor_proposal_id', $proposal->id)->get();

                $parent = User::find($proposal->parent_id);
                $parentDetails = [
                    'name' => $parent->name,
                    'email' => $parent->email,
                    'mobile_number' => $parent->userDetails->mobile_number ?? '',
                    'state' => $parent->userDetails->state ?? '',
                    'city' => $parent->userDetails->city ?? '',
                    'pincode' => $parent->userDetails->pincode ?? '',
                    'full_address' => $parent->userDetails->full_address ?? '',
                    'parent_id' => $parent->id ?? '',
                ];

                $students = $kids->map(function ($kid) {
                    $parentKid = ParentKids::find($kid->parent_kid_id);
                    return [
                        'student_id' => $parentKid->id,
                        'student_name' => $parentKid->student_name,
                        'class_name' => $parentKid->divisions->class_name,
                        'tutor_proposal_kid_id' => $parentKid->tutorProposalKid->id,
                    ];
                });

                return [
                    'tutor_proposal_id' => $proposal->id,
                    'parent' => $parentDetails,
                    'students' => $students,
                    'status' => 'success',
                ];
            });


            $return = ['data' => $response, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }


    /**
     * Accept Invitation By parent.
     *
     * @return Renderable
     * @method GET
     * @url /api/tutor/accept-reject-invitation
     */
    public function acceptRejectInvitation(Request $request)
    {
        try {
            $request->validate([
                'tutor_proposal_id' => 'required',
                'status' => 'required',
            ]);

            $kids = explode(",", $request->tutor_proposal_kid_id);
            $tutorProposals = TutorProposal::where('id', $request->tutor_proposal_id)->first();
            if ($request->status == 'accept') {
                foreach ($kids as $kid) {
                    TutorProposalKid::where('parent_kid_id', $kid)->where('tutor_proposal_id', $request->tutor_proposal_id)->update([
                        'accepted' => 'YES'
                    ]);
                }
                $tutorProposals->update(['status' => 'accepted_by_tutor']);
                $data = [
                    'message' => 'Request has been accepted',
                ];
                $tutor = User::find(Auth::id());
                $parent = User::find($tutorProposals->parent_id);
                $title = 'Request Accepted';
                $description = $tutor->name . '  ' .'has accepted your request';
                FcmNotification::sendNotification(notificationParameter($title, $description, $parent->userDetails->firebase_token,Auth::id(), $parent->userDetails->user_id));
            } else {
                $studentIds = ParentKids::where('user_id', $tutorProposals->parent_id)->pluck('id')->toArray();

                StudentTutorWeeklyRoutine::whereIn('student_id', $studentIds)
                    ->where('tutor_id', $tutorProposals->tutor_id)
                    ->delete();
                ParentExamsStudentsSubjectsMarking::whereIn('parent_kids_id', $studentIds)
                    ->delete();
                TutorParentKidSession::whereIn('parent_kid_id', $studentIds)
                    ->where('tutor_id', $tutorProposals->tutor_id)
                    ->delete();
                TutorProposal::where('parent_id', $tutorProposals->parent_id)
                    ->where('tutor_id', $tutorProposals->tutor_id)
                    ->delete();

                $tutorProposals->update(['status' => 'rejected_by_tutor']);
                $data = [
                    'message' => 'Request has been rejected',
                ];

                $tutor = User::find(Auth::id());
                $parent = User::find($tutorProposals->parent_id);
                $title = 'Request Rejected';
                $description = $tutor->name .'  ' .'has rejected your request';
                FcmNotification::sendNotification(notificationParameter($title, $description, $parent->userDetails->firebase_token,Auth::id(), $parent->userDetails->user_id));
            }

            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
