<?php

namespace CodeHunger\Admin\Seller\Http\Controllers;

use CodeHunger\Admin\Seller\Entities\ParentTutorPaymentDetail;
use CodeHunger\Admin\Seller\Facade\RazorPay;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Exception;


class PaymentController extends Controller
{
    /**
     * @method POST /api/order/razorpay-generate-order-id
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * Fetch all parent-tutor payment transactions.
     */
    public function razorpayGenerateOrderId(Request $request)
    {
        try {
            $razorpayOrder = RazorPay::createOrder(3500);
            ParentTutorPaymentDetail::where('parent_id', $request->parent_id)
                ->where('tutor_id', $request->tutor_id)
                ->where('commission_amount_status', 'pending')
                ->update([
                    'transaction_id' => $razorpayOrder['order_id'],
                    'commission_amount' => 35,
                    'api_response' => json_encode($razorpayOrder),
                ]);
            $return = [
                'data' => [
                    'transaction_id' => $razorpayOrder['order_id'],
                    'commission_amount' => 35,
                ],
                'type' => 'success'
            ];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to verify the Payment Signature of Razorpay Payment
     * @method POST /api/order/razorpay-verify-payment-signature
     * @param VerifyPaymentSignatureRequest $request
     * @return JSON
     */

    public function verifyPaymentSignature(Request $request)
    {
        try {
            $verifySignature = RazorPay::verifyPaymentSignature($request);
            if ($verifySignature) {
                $parentTutorPaymentDetails = ParentTutorPaymentDetail::where('transaction_id', $request->transaction_id)->first();
                $parentTutorPaymentDetails->update([
                    'commission_amount_status' => 'success',
                ]);

                $return = ['data' => ['parent_tutor_payment_details' => $parentTutorPaymentDetails], 'type' => 'success'];
                return responseMessage($return);
            }
            throw new Exception('Invalid Payment Response. Please Try Again!');
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * This api is used to get the payment history of parent and tutor
     * 
     * @param Request $request
     * @method POST /api/order/payment-history
     * @return response
     */
    public function paymentHistory(Request $request)
    {
        try {
            $paymentHistory = ParentTutorPaymentDetail::where('parent_id', $request->parent_id)
                ->where('tutor_id', $request->tutor_id)
                ->get();
            $return = ['data' => ['payment_history' => $paymentHistory], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
