<?php

namespace CodeHunger\Admin\Seller\Utility;

use CodeHunger\Admin\Seller\Facade\CurlRequest;
use Exception;

class RazorPayApi
{
    /**
     * This class communicates with the RazorPay API
     * Functionality: Create Order
     */

   
    const RAZORPAY_API = "https://api.razorpay.com/v1/";
    const CREATE_ORDER_ENDPOINT = "orders";

    /**
     * Switch test Razorpay For recharge Credentials
     */
    // const RAZORPAY_USERNAME = "rzp_test_NiHQuYE47xclqZ";
    // const RAZORPAY_PASSWORD = "1XYn5NEc6ICAZ8dHgRwlEB8H";


     /**
     * Switch live Razorpay For recharge Credentials
     */
    const RAZORPAY_USERNAME = "rzp_live_vPInbzn2ptmKv3";
    const RAZORPAY_PASSWORD = "ET03ILMp3WaOGphdWoHcjI1P";

    

    
    const CURRENCY = "INR";

    /**
     * This function is used to create an order
     * @param $amount
     * @return Array
     */

    public function createOrder($amount)
    {
        try {
            $orderData = [
                'amount' => $amount,
                'currency' => self::CURRENCY,
            ];
            $requestEndpoint = self::RAZORPAY_API . self::CREATE_ORDER_ENDPOINT;
            $auth = self::RAZORPAY_USERNAME . ':' . self::RAZORPAY_PASSWORD;
            $newOrder = CurlRequest::postRequest($requestEndpoint, $orderData, auth: $auth);
            if (empty($newOrder['id'])) {
                throw new Exception('Error Creating Order. Response: ' . json_encode($newOrder));
            }
            $data = [
                'order_id' => $newOrder['id'],
                'response' => $newOrder
            ];
            return $data;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to verify the Payment Signature
     * @param Request $request
     * @return Boolean
     */

    public function verifyPaymentSignature($request)
    {
        try {
            $generatedSignature = hash_hmac(
                "sha256",
                $request->transaction_id . "|" . $request->razorpay_payment_id,
                $request->key_secret
            );
            if ($generatedSignature == $request->razorpay_signature) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
