<?php

namespace Modules\Tutor\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Tutor\Entities\TutorParentKidSession;

class TutorParentKidSessionController extends Controller
{
    /**
     * Store a new tutor-parent-kid session.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     *
     * @method POST /api/tutor/tutor-parent-kid-session
     * @param integer parent_kid_id - ID of the parent-kid relationship (foreign key from parent_kids table).
     * @param float|null monthly_fee - Monthly fee for the session.
     * @param string|null coaching_timing - Coaching time slot (e.g., "10:00 AM - 12:00 PM").
     * @param string|null monthly_payout_date - Payout date (e.g., "15th of every month").
     * @return JSON Response with session details or error message.
     */
    public function store(Request $request)
    {
        try {
            // $validator = Validator::make($request->all(), [
            //     'parent_kid_id' => 'required|exists:parent_kids,id',
            //     'monthly_fee' => 'nullable|numeric',
            //     'coaching_timing' => 'nullable|string',
            //     'monthly_payout_date' => 'nullable|string',
            // ]);

            // if ($validator->fails()) {
            //     return response()->json(['errors' => $validator->errors()], 422);
            // }

            $tutorId = Auth::id();
            $tutor = User::find($tutorId);

            if (!$tutor) {
                return response()->json(['message' => 'Tutor not found'], 404);
            }

            if ($tutor->type != 'tutor') {
                return response()->json(['message' => 'This is not Tutor'], 404);
            }

            $isSessionExists = TutorParentKidSession::where('parent_kid_id', $request->parent_kid_id)
                ->where('tutor_id', $tutorId)
                ->first();
            if ($isSessionExists) {
                if(isset($request->monthly_fee)) {
                    $isSessionExists->update([
                        'monthly_fee' => $request->monthly_fee,
                    ]);
                } elseif(isset($request->coaching_timing)) {
                    $isSessionExists->update([
                        'coaching_timing' => $request->coaching_timing,
                    ]);
                } elseif(isset($request->monthly_payout_date)) {
                    $isSessionExists->update([
                        'monthly_payout_date' => $request->monthly_payout_date,
                    ]);
                } 
                $session = $isSessionExists;
            } else {
                $session = TutorParentKidSession::create([
                    'parent_kid_id' => $request->parent_kid_id,
                    'tutor_id' => $tutorId,
                    'monthly_fee' => $request->monthly_fee ?? NULL,
                    'coaching_timing' => $request->coaching_timing ?? NULL,
                    'monthly_payout_date' => $request->monthly_payout_date ?? NULL,
                ]);
            }

            $data = [
                'data' => $session,
                'message' => 'Session created successfully!',
            ];

            $return = ['data' => ['data' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to get the tutor parent kid session
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @method POST /api/tutor/get-tutor-parent-kid-session
     */
    public function getTutorParentKidSession(Request $request)
    {
        try {
            // $tutorId = Auth::id();
            // $tutor = User::find($tutorId);
            // if (!$tutor) {
            //     return response()->json(['message' => 'Tutor not found'], 404);
            // }
            $sessions = TutorParentKidSession::where('tutor_id', $request->tutor_id)->where('parent_kid_id', $request->parent_kid_id)->get();
            $data = [
                'data' => $sessions,
                'message' => 'Tutor sessions fetched successfully!',
            ];

            $return = ['data' => ['data' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
