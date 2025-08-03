<?php

namespace Modules\Tutor\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Subject\Entities\Subject;
use Modules\Tutor\Entities\TutorClass;
use Modules\User\Entities\UserDetails;
use Modules\Division\Entities\Division;
use Modules\Parent\Entities\ParentExam;
use Modules\Parent\Entities\ParentKids;
use Modules\Tutor\Entities\TutorSubject;
use Modules\Parent\Entities\TutorProposal;
use Modules\Parent\Entities\TutorProposalKid;

class TutorController extends Controller
{
    /**
     * tutor add class subject details
     * @method POST /api/tutor/add-class-subject-details
     * @param Request $request
     * @return JSON
     */
    public function addClassSubjectDetails(Request $request)
    {

        try {
            $request->validate([
                'division_id' => 'required|exists:divisions,id',
                'subject_id' => 'nullable|exists:subjects,id',
                'expertise' => 'nullable|in:YES,NO',
            ]);

            $user_id = Auth::id();
            $expertise = $request->input('expertise', 'NO');
            if ($request->input('expertise') == NULL) {
                $expertise = 'NO';
            }


            $dataClass = [];
            $dataSubject = [];
            // check alreay insert user class than not insert data
            if (!TutorClass::where('user_id', $user_id)->where('division_id', $request->division_id)->exists()) {
                $dataClass = [
                    'user_id' => $user_id,
                    'division_id' => $request->division_id,
                ];
                TutorClass::create($dataClass);
            } else {
                $dataClass = [
                    "message" => 'division_id already exit.',
                ];
            }


            if ($request->input('subject_id') != NULL) {
                if (TutorSubject::where('user_id', $user_id)->where('division_id', $request->division_id)->where('subject_id', $request->subject_id)->exists()) {
                    throw new Exception("Subject ID $request->subject_id already exist.");
                }

                $dataSubject = [
                    'user_id' => $user_id,
                    'subject_id' => $request->subject_id,
                    'division_id' => $request->division_id,
                    'expertise' => $expertise,
                ];

                TutorSubject::create($dataSubject);
            } else {
                $dataSubject = [
                    "message" => 'subject_id Not Insert.',
                ];
            }

            $allTutorClass = TutorClass::with('division', 'user')->get();
            $allTutorClassSubject = TutorSubject::with('subject', 'division', 'user')->get();

            $return = ['data' => ['tutor_class' => $dataClass, 'tutor_subject' => $dataSubject, 'all_tutor_class' => $allTutorClass, 'all_tutor_class_subject' => $allTutorClassSubject, 'status' => 'success'], 'type' => 'success'];

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * tutor remove class subject details
     *
     * @method POST /api/tutor/remove-class-subject-details
     * @param Request $request
     * @return JSON
     */
    public function removeClassSubjectDetails(Request $request)
    {
        try {
            $request->validate([
                'division_id' => 'required|exists:divisions,id',
                'subject_id' => 'nullable|exists:subjects,id',
                'expertise' => 'nullable|in:YES,NO',
            ]);

            $user = Auth::user();

            if ($request->has('division_id') & !$request->has('subject_id')) {
                TutorClass::where('user_id', Auth::id())->where('division_id', $request->division_id)->delete();
                TutorSubject::where('user_id', Auth::id())->where('division_id', $request->division_id)->delete();
            }
            if ($request->has('division_id') & $request->has('subject_id')) {
                TutorSubject::where('user_id', Auth::id())->where('division_id', $request->division_id)->where('subject_id', $request->subject_id)->delete();
            }

            $data = [
                'user' => $user,
                'user_details' => $user->userDetails,
                'tutor_classes' => TutorClass::with('division')->where('user_id', $user->id)->get(),
                'tutor_subjects' => TutorSubject::with('subject')->where('user_id', $user->id)->get(),
                'all_classes' => Division::get(),
                'all_subjects' => Subject::get(),
            ];

            $return = ['data' => ['user' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
    /**
     * Search for tutor.
     *
     * @param Request $request
     * @return Renderable
     * @method POST
     * @url /api/tutor/search
     */
    public function searchTutors(Request $request)
    {
        try {
            $pincode = Auth::user()->userDetails->pincode;

            $searchKeyword = $request->input('search_keyword');

            $tutor = UserDetails::where('identification_id', $searchKeyword)->with([
                'user',
                'user.tutorSubjects.division',
                'user.tutorClasses.division',
                'user.tutorSubjects.subject',
                'user.userDetails.tutorDivisionCharges',
                'user.userDetails.tutorProposal',
            ])->get();

            if ($searchKeyword && count($tutor) == 0) {
                $query = UserDetails::query();
                $query->where('pincode', $pincode)
                    ->whereHas('user', function ($query) {
                        $query->where('type', 'tutor');
                    })
                    ->orwhere('identification_id', 'like', "%{$searchKeyword}%")
                    ->orWhereHas('user', function ($query) use ($searchKeyword) {
                        $query->where('name', 'like', "%{$searchKeyword}%");
                    })
                    ->orWhereHas('user.tutorClasses.division', function ($query) use ($searchKeyword) {
                        $query->where('id', 'like', "%{$searchKeyword}%");
                    })
                    ->orWhereHas('user.tutorClasses.division', function ($query) use ($searchKeyword) {
                        $query->where('class_name', 'like', "%{$searchKeyword}%");
                    })
                    ->orWhereHas('user.tutorSubjects.subject', function ($query) use ($searchKeyword) {
                        $query->where('subject_name', 'like', "%{$searchKeyword}%");
                    });
                $query->whereHas('user', function ($query) {
                    $query->where('type', 'tutor');
                });

                $tutor = $query->with([
                    'user',
                    'user.tutorSubjects.division',
                    'user.tutorClasses.division',
                    'user.tutorSubjects.subject',
                    'user.userDetails.tutorDivisionCharges',
                    'user.userDetails.tutorProposal',
                ])->get();
            }

            if ($tutor->isEmpty()) {
                $return = [
                    'data' => ['message' => 'No tutor found for the provided search keyword.'],
                    'type' => 'success',
                ];
            } else {
                $return = [
                    'data' => [
                        'tutor' => $tutor,
                        'status' => 'success',
                    ],
                    'type' => 'success',
                ];
            }

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }


    /**
     * Find Near By tutor.
     *
     * @return Renderable
     * @method GET
     * @url /api/tutor/nearby
     */

    public function findTutorsByPincode()
    {
        try {

            $userDetails = UserDetails::where('user_id', Auth::id())->first();

            $pincode = $userDetails->pincode;

            if (!$pincode) {
                $return = [
                    'data' => ['message' => 'Pincode not found for the user.'],
                    'type' => 'error',
                ];
            }

            $invitedTutorIds = TutorProposal::where('parent_id', Auth::id())
                ->pluck('tutor_id')
                ->toArray();

            $tutors = UserDetails::where('pincode', $pincode)
                ->whereHas('user', function ($query) {
                    $query->where('type', 'tutor');
                })
                ->whereNotIn('user_id', $invitedTutorIds)
                ->with([
                    'user',
                    'user.tutorSubjects.division',
                    'user.tutorClasses.division',
                    'user.tutorSubjects.subject',
                    'user.userDetails.tutorDivisionCharges',
                ])
                ->get();

            if ($tutors->isEmpty()) {
                $return = [
                    'data' => ['message' => 'No tutors found for the provided pincode.'],
                    'type' => 'success',
                ];
            } else {
                $return = [
                    'data' => [
                        'tutors' => $tutors,
                        'status' => 'success'
                    ],
                    'type' => 'success'
                ];
            }
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Get the parement exam via parent id
     * 
     * @method POS /api/tutor/get-parent-exam-details
     * @param \Illuminate\Http\Request $request
     * @return \json
     */
    public function getParentExamDetails(Request $request)
    {
        try {
            $request->validate([
                'parent_id' => 'required',
            ]);
            $parentExam = ParentExam::where('user_id', $request->parent_id)->get();
            $return = ['data' => ['parentExam' => $parentExam, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }


    /**
     * Get the tutor by identifcation id
     * 
     * @param \Illuminate\Http\Request $request
     * @method POST /api/tutor/get-tutor-by-identification-id
     * @return json
     */
    public function getTutorByIdentificationId(Request $request)
    {
        try {
            $request->validate([
                'identification_id' => 'required',
            ]);
            $userDetails = UserDetails::where('identification_id', $request->identification_id)->with([
                'user',
                'user.tutorSubjects.division',
                'user.tutorClasses.division',
                'user.tutorSubjects.subject',
                'user.userDetails.tutorDivisionCharges',
                'user.userDetails.tutorProposal',
            ])->first();
            $return = ['data' => ['user_details' => $userDetails, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
