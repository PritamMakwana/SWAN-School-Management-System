<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Mail;
use Illuminate\Support\Facades\Auth;
use Modules\Attendance\Entities\Parade;
use Modules\Unit\Entities\Institute;

class MobileLoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
     */

    // use AuthenticatesUsers;

    /**
     * This function is used to validate the E-Mail and send OTP to that E-Mail
     * @param Request
     * @return Jsonresponse
     * @method POST
     */
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);
            $user = User::where('email', $request->email)->firstOrFail();
            $otp = rand(1000, 9999);
            $details = [
                'name' => $user->name,
                'otp' => $otp,
            ];
            Mail::send('emails.loginOtpEmail', compact('details'), function ($message) use ($request) {
                $message->to($request->email, $request->name)->subject('Your OTP For Login');
            });
            $user->otp = $otp;
            $user->otp_expiration = Carbon::now()->toDateTimeString();
            $user->update();
            $return = ['data' => $user, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to verify the OTP
     * @param Request
     * @return Jsonresponse
     * @method POST api/user/login-email-otp-verify
     */

    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|min:4|max:4',
            ]);
            $user = User::where('email', $request->email)->firstOrFail();

            if (!$user) {
                $return = ['data' => ['message' => "Please Create Your Account First", 'status' => 'error'], 'type' => 'success'];
                return responseMessage($return);
            }
            if ($user->otp == $request->otp) {
                $start = Carbon::parse($user->otp_expiration);
                $end = Carbon::parse(Carbon::now()->toDateTimeString());
                $diff = $start->diffInMinutes($end);
                if ($diff <= 5) {
                    $paradeDetails = [];
                    if($user->role->slug != 'admin') {
                        $institutes = Institute::where($user->role->slug . '_user_id', $user->id)->get();
                        foreach ($institutes as $institute) {
                            $parades = Parade::where('institute_id', $institute->id)->get();
                            $paradeDetails[] = [
                                'institute_id' => $institute->id,
                                'institute_name' => $institute->institute_name,
                                'aws_collection_id' => $institute->aws_collection_id,
                                'parade' => $parades
                            ];
                        }
                    }
                    $token = $user->createToken('userToken')->accessToken;
                    $return = ['data' => ['token' => $token, 'parade' => $paradeDetails, 'user' => $user, 'role' => $user->role->slug, 'status' => 'success'], 'type' => 'success'];

                    return responseMessage($return);
                } else {
                    $return = ['data' => ['message' => 'Otp Has Been Expired', 'status' => 'error'], 'type' => 'success'];
                    return responseMessage($return);
                }
            } else {
                $return = ['data' => ['message' => "Invalid OTP, Please Try Again", 'status' => 'error'], 'type' => 'success'];
                return responseMessage($return);
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
