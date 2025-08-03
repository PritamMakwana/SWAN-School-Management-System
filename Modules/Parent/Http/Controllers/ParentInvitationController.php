<?php

namespace Modules\Parent\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Parent\Entities\ParentKids;
use Modules\Parent\Entities\TutorProposal;

class ParentInvitationController extends Controller
{
    /**
     * parent add stadent details
     * @method GET /api/parent/sent-invitation
     * @return JSON
     */

    public function parentSentInvitation()
    {
        try {

            $tutorProposals = TutorProposal::with([
                'tutor',
                'tutor.userDetails',
                'tutor.tutorSubjects.division',
                'tutor.tutorClasses.division',
                'tutor.tutorSubjects.subject',
                'tutor.userDetails.tutorDivisionCharges'
            ])
                ->where('parent_id', Auth::id())
                ->get();

            $return = ['data' => ['parent_sent_invitation' => $tutorProposals, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}

