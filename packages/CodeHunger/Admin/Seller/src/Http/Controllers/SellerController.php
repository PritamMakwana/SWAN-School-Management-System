<?php

namespace CodeHunger\Admin\Seller\Http\Controllers;

use App\Models\User;
use CodeHunger\Admin\Seller\Entities\ParentTutorPaymentDetail;
use CodeHunger\SendFcmNotification\Facade\FcmNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SellerController extends Controller
{

    /**
     * @method GET /api/order/get-parent-tutor-payment-transaction
     * @param void
     * @return \Illuminate\Http\JsonResponse
     * Fetch all parent-tutor payment transactions.
     */
    public function index(Request $request)
    {
        try {
            $paymentDetails = ParentTutorPaymentDetail::where('month',$request->month)->where('tutor_id', $request->tutor_id)->where('parent_id', $request->parent_id)->with(['parent', 'tutor'])->get();
            $return = ['data' => ['data' => $paymentDetails, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * @method POST /api/order/parent-tutor-payment-transaction
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * Store a new parent-tutor payment transaction.
     */
    public function store(Request $request)
    {
        try {
            $parent = User::find($request->parent_id);
            if ($parent->type != 'parent') {
                return response()->json(['message' => 'This is not Parent'], 404);
            }

            $tutor = User::find($request->tutor_id);
            if ($tutor->type != 'tutor') {
                return response()->json(['message' => 'This is not Tutor'], 404);
            }

            $isPaymentDetailExists = ParentTutorPaymentDetail::where('parent_id', $request->parent_id)
                ->where('tutor_id', $request->tutor_id)
                ->where('teaching_amount_status', 'pending')
                ->first();
            if ($isPaymentDetailExists) {
                $isPaymentDetailExists->update([
                    'teaching_amount_status' => $request->teaching_amount_status,
                ]);
            } else {
                $paymentDetail = ParentTutorPaymentDetail::create([
                    'teaching_amount' => $request->teaching_amount ?? NULL,
                    'send_via' => $request->send_via ?? NULL,
                    'parent_id' => $request->parent_id ?? NULL,
                    'tutor_id' => $request->tutor_id ?? NULL,
                    'teaching_amount_status' => $request->teaching_amount_status ?? NULL,
                    'commission_amount' => $request->commission_amount ?? NULL,
                    'commission_amount_status' => $request->commission_amount_status ?? NULL,
                    'transaction_id' => $request->transaction_id ?? NULL,
                    'api_response' => $request->api_response ?? NULL,
                    'month' => $request->month ?? NULL,
                ]);
            }

            $data = [
                'data' => $paymentDetail,
                'message' => 'Parent-Tutor payment transaction created successfully!',
            ];
            $title = 'Payment Claimed';
            $description = $parent->name.' '.'is claiming he/she paid your service fee, Please verify it';
            FcmNotification::sendNotification(notificationParameter($title, $description, $tutor->userDetails->firebase_token,$parent->id, $tutor->id));
            $return = ['data' => ['data' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to update payment transaction.
     * 
     * @method POST /api/order/update-parent-tutor-payment-transaction
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateParentTutorPaymentTransaction(Request $request)
    {
        try {
            $paymentDetails = ParentTutorPaymentDetail::where('id', $request->parent_tutor_payment_detail_id)->first();
            $paymentDetails->update([
                'teaching_amount_status' => $request->teaching_amount_status,
            ]);
            $return = ['data' => ['data' => $paymentDetails, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
