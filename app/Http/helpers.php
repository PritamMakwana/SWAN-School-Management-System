<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

/**
 * This function is used to save the Image to desired path
 * @param Image
 * @return ImagePath
 */
function saveImage($image, $path)
{
    $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
    $image->move(public_path($path), $imageName);
    return url($path . '/' . $imageName);
}


/**
 * This function is used to delete the Image to desired path
 * @return ImagePath
 */
function deleteImage($imageUrl)
{
    $imagePath = parse_url($imageUrl, PHP_URL_PATH);
    $fullImagePath = public_path($imagePath);

    if (File::exists($fullImagePath)) {
        File::delete($fullImagePath);
    }
}

/**
 * This function is used to save the Image to desired path
 * @param Image
 * @return ImagePath
 */
function saveStudentImage($image, $path)
{
    $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
    $image->move(public_path($path), $imageName);
    return [
        'image_name' => $imageName,
        'url' => url($path . '/' . $imageName)
    ];
}

//format the date in 26-Apr-2021 9:02 am
function formatDateTime($date)
{
    return date('d-M-Y g:i a', strtotime($date));
}

//format the date in 26-Apr-2021
function formatDate($date)
{
    return date('d-M-Y', strtotime($date));
}

//format the date in 22-jul-2021
function dateTime12Hr($date)
{
    return date('h:i:s a d-M-Y', strtotime($date));
}

//check url is active or not
function isActive($url)
{
    if (Request::segment(1) == $url) {
        return 'active';
    } else {
        return 'no-class';
    }
}

//get Current date time
function getCurrenDateTime()
{
    return Carbon\Carbon::now()->toDateTimeString();
}
//get current date 2021-06-02 18:26:37
function currentDateTime($date)
{
    return Carbon\Carbon::now('d-M-Y g:i a', strtotime($date));
}
//get current month july 20121
function currentMonthYear($date)
{
    return Carbon\Carbon::now('F j, Y', strtotime($date));
}
//get time difference
function getTimeDifference($endTime, $startTime)
{
    $t1 = strtotime($endTime);
    $t2 = strtotime($startTime);
    $diff = $t1 - $t2;
    $hours = round($diff / (60 * 60), 2);
    return $hours / 2;
}

//convert the dateTime With 24 to 12 hours
function convertdt24To12($dt = "")
{
    return date("d-M-Y g:iA", strtotime($dt));
}

//get the difference of dateTime
function getdtDiffBetween($dt1 = "", $dt2 = "")
{
    $startTime = \Carbon\Carbon::parse($dt1);
    $endTime = \Carbon\Carbon::parse($dt2);

    $diffBetweenDt = $startTime->diff($endTime)->format('%H:%I:%S') . " Minutes";

    return $diffBetweenDt;
}

//get default profile pic
function profilePic()
{
    try {
        $profilePic = \Auth::user()->profile_pic;

        if (!$profilePic) {
            $profilePic = url('/User/default_profile_pic/avatar.png');
        }

        return $profilePic;
    } catch (Exception $e) {
        return redirect()->to(route('login'));
    }
}

//get configuration data
function getConfig($code = '')
{

    $configuration = [];
    $configuration = \Modules\Configurations\Entities\Configurations::where('config', $code)->select('value')->first();
    if (isset($configuration)) {
        $configuration = $configuration->toArray();
        return $configuration['value'];
    }
}

/**
 * return the response as per the request behaviour
 * @param array $params
 * @param object $e
 * @return  json message
 */
function responseMessage(array $params = [], $e = '')
{
    if ($e != '') {
        \Log::error($e->getMessage() . ' ' . 'at line number' . ' ' . $e->getline() . ' ' . 'in file name' . ' ' . $e->getFile());
    }
    $validationMessage = [];
    $errorMessage = [];
    $success = true;
    if (array_key_exists('validationMessage', $params) && !empty($params['validationMessage'])) {
        $validationMessage = $params['validationMessage'];
        $success = false;
    }

    if (array_key_exists('errorMessage', $params) && !empty($params['errorMessage'])) {
        $errorMessage = $params['errorMessage'];
        $success = false;
    }

    switch ($params['type']) {
        case 'success':
            return response(['results' => $params['data'], 'errors' => ['validationMessage' => $validationMessage, 'errorMessage' => $errorMessage], 'status' => $success], 200);
            break;

        case 'error':
            $err = collect();
            if (isset($validationMessage) && is_object($validationMessage) && !empty($validationMessage->messages())) {
                foreach ($validationMessage->messages() as $key => $validationMsg) {
                    foreach ($validationMsg as $msg) {
                        $err->push([$key => $msg]);
                    }
                }
            }
            return response(['results' => $params['data'], 'errors' => ['validationMessage' => $err, 'errorMessage' => $errorMessage], 'status' => $success], 422);
            break;

        default:
            return "Please check given: {$params['type']} and {json_encode($params)}";
    }
}

/**
 * this function send email otp
 *
 * @param string $email
 * @param string $name
 * @return string
 */
function sendOtp($email, $name)
{
    $otp = rand(100000, 999999);
    $details = [
        'name' => $name,
        'otp' => $otp,
    ];
    Mail::send('emails.loginOtpEmail', compact('details'), function ($message) use ($email, $name) {
        $message->to($email, $name)->subject('Your OTP For Login');
    });
    return $otp;
}

function notificationParameter($title, $description, $fbToken, $fromUserId = null, $toUserId = null)
{
    return [
        'title' => $title,
        'description' => $description,
        'fcm_token' => $fbToken,
        'from_user_id' => $fromUserId,
        'to_user_id' => $toUserId
    ];
}


