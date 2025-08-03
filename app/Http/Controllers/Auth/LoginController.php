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

class LoginController extends Controller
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
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * This function is used to Authenticate the users
     * @param Request
     * @return Jsonresponse
     * @method POST /login/
     */

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('login');
        }
    }

    // /**
    //  * This function is used to validate the E-Mail and send OTP to that E-Mail
    //  * @param Request
    //  * @return Jsonresponse
    //  * @method POST
    //  */

    // public function sendOtp(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'email' => 'required|email',
    //         ]);
    //         $user = User::where('email', $request->email)->firstOrFail();
    //         $otp = rand(1000, 9999);
    //         $details = [
    //             'name' => $user->name,
    //             'otp' => $otp,
    //         ];
    //         Mail::send('emails.loginOtpEmail', compact('details'), function ($message) use ($request) {
    //             $message->to($request->email, $request->name)->subject('Your OTP For Login');
    //         });
    //         $user->otp = $otp;
    //         $user->otp_expiration = Carbon::now()->toDateTimeString();
    //         $user->update();
    //         return response('Check Your E-Mail For OTP. You Will Receive OTP Within 50-60 Seconds', 200);
    //     } catch (Exception $e) {
    //         return response($e->getMessage(), 422);
    //     }
    // }

    // /**
    //  * This function is used to verify the OTP
    //  * @param Request
    //  * @return Jsonresponse
    //  * @method POST
    //  */

    // public function verifyOtp(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'email' => 'required|email',
    //             'otp' => 'required|min:4|max:4',
    //         ]);
    //         $user = User::where('email', $request->email)->firstOrFail();
    //         if ($user->otp == $request->otp) {
    //             $start = Carbon::parse($user->otp_expiration);
    //             $end = Carbon::parse(Carbon::now()->toDateTimeString());
    //             $diff = $start->diffInMinutes($end);
    //             if ($diff <= 5) {
    //                 Auth::loginUsingId($user->id);
    //                 return response("Login Success, Redirecting To Dashboard", 200);
    //             } else {
    //                 return response("OTP Expired, Please Generate New One", 422);
    //             }
    //         } else {
    //             return response("Invalid OTP, Please Try Again", 422);
    //         }
    //     } catch (Exception $e) {
    //         return response($e->getMessage(), 422);
    //     }
    // }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect()->route('login');
    }


    public function showLoginForm()
    {
        return view('auth.login');
    }
}
