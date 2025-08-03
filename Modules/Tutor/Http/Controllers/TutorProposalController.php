<?php

namespace Modules\Tutor\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Parent\Entities\TutorProposal;

class TutorProposalController extends Controller
{
    /**
     * Get Tutor Proposals by Status.
     *
     * @method POST
     * @url /api/tutor/tutor-proposals/status-wise-data
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTutorProposalsByStatus(Request $request)
    {
        try {
            $request->validate([
                'status' => 'required|in:request_to_hire,accepted_by_tutor,rejected_by_tutor,approve_by_parent',
            ]);

            if (Auth::user()->type != 'tutor') {
                return response()->json(['message' => 'This is not Tutor'], 404);
            }

            $tutorProposalsStatusWise = TutorProposal::where('tutor_id', Auth::id())
                ->where('status', $request->status)
                ->with(['tutor', 'tutor.userDetails', 'tutor.tutorClasses', 'tutor.tutorSubjects', 'tutor.tutorSubjects.subject', 'tutor.tutorClasses.division', 'parent', 'parent.userDetails', 'parent.parentKids.divisions'])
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
}
