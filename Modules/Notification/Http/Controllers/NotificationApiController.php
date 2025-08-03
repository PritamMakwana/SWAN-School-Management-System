<?php

namespace Modules\Notification\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Auth;
use Modules\Notification\Entities\ManageNotification;

class NotificationApiController extends Controller
{
    /**
     * Get all notifications for the authenticated user.
     *
     * @method GET /api/notification/get
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNotification()
    {
        try {
            $mangeNotification = ManageNotification::with('fromUser','toUser')->where("to_user_id", Auth::user()->id)->get();
            if ($mangeNotification->isEmpty()) {
                return response()->json(['message' => 'No Notification Available.'], 404);
            }
            $return = ['data' => ['data' => $mangeNotification, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
