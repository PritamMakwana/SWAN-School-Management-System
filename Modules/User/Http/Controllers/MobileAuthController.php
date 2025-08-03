<?php

namespace Modules\User\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class MobileAuthController extends Controller
{

    /**
     * Create a new user.
     * @return Response
     * @method POST
     * @url /api/user/signup
     */
    public function signup(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $data = $request->all();

            $data['email_otp'] = sendOtp($request->email, $request->name);
            $isEmailExist = User::where('email', $request->email)->first();

            if ($isEmailExist) {
                $isEmailExist->update([
                    'email_otp' => $data['email_otp'],
                ]);
                $return = ['data' => ['user' => $isEmailExist, 'status' => 'error', 'message' => 'This email already exist in our system, we again sent OTP on this email, please check.'], 'type' => 'success'];
            } else {
                $data['password'] = Hash::make($request->password);
                $user = User::create($data);
                $return = ['data' => ['user' => $user, 'status' => 'success'], 'type' => 'success'];
            }

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Verify the email otp
     * @return Response
     * @method POST
     * @url /api/user/verify-email-otp
     */
    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'email_otp' => 'required',
            ]);
            $user = User::with('userDetails')->where('email', $request->email)->where('email_otp', $request->email_otp)->first();
            if ($user) {
                $token = $user->createToken('userToken')->accessToken;
                $user->update([
                    'email_verified_at' => Carbon::now(),
                ]);
                $return = ['data' => ['token' => $token, 'user' => $user, 'status' => 'success'], 'type' => 'success'];
            } else {
                $return = ['data' => ['user' => $user, 'status' => 'error', 'message' => 'This user does not exist'], 'type' => 'success'];
            }

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Verify the email otp
     * 
     * @return Response
     * @method POST
     * @url /api/user/login
     */
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $user = User::with('userDetails')->where('email', $request->email)->first();

            if (Hash::check($request->password, $user->password)) {
                $token = $user->createToken('userToken')->accessToken;
                $return = ['data' => ['token' => $token, 'user' => $user,  'status' => 'success'], 'type' => 'success'];
            } else {
                $return = ['data' => ['user' => $user, 'status' => 'error', 'message' => 'Password is not correct, Please Reset It.'], 'type' => 'success'];
            }

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * send the otp
     * 
     * @return Response
     * @method POST
     * @url /api/user/send-otp
     */
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            $data['email_otp'] = sendOtp($request->email, $request->name);
            $isEmailExist = User::where('email', $request->email)->first();

            if ($isEmailExist) {
                $isEmailExist->update([
                    'email_otp' => $data['email_otp'],
                ]);
                $return = ['data' => ['user' => $isEmailExist, 'status' => 'success'], 'type' => 'success'];
            } else {
                $return = ['data' => ['user' => $isEmailExist, 'status' => 'error', 'message' => 'This email doesnot exist.'], 'type' => 'success'];
            }

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }


    /**
     * Reset the password
     * 
     * @return Response
     * @method POST
     * @url /api/user/reset-password
     */
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'email_otp' => 'required'
            ]);

            $user = User::with('userDetails')->where('email', $request->email)->where('email_otp', $request->email_otp)->first();

            if ($user) {
                $user->update([
                    'password' => Hash::make($request->password),
                ]);
                $token = $user->createToken('userToken')->accessToken;
                $return = ['data' => ['token' => $token, 'user' => $user,  'status' => 'success'], 'type' => 'success'];
            } else {
                $return = ['data' => ['user' => $user, 'status' => 'error', 'message' => 'OTP Mismatched'], 'type' => 'success'];
            }

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
