<?php

namespace Modules\User\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\User\Entities\UserDetails;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserDetailsController extends Controller
{

    /**
     * add User Details
     * @method POST /api/user/add-user-details
     * @param Request $request
     * @return JSON
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        try {
            $request->validate([
                'mobile_number' => 'min:10|max:10',
                'state' => 'string',
                'city' => 'string',
                'pincode' => 'numeric',
                'full_address' => 'string',
                'gender' => $user->type === 'tutor' ? 'required|in:male,female,other' : 'nullable',
            ]);

            $imagePath = "";
            if ($request->photo) {
                $imageName = time() . bin2hex(random_bytes(5)) . '.' . $request->photo->extension();
                $request->photo->move(public_path('userphoto/image'), $imageName);
                $imagePath = url('userphoto/image' . '/' . $imageName);
            }
            $data = [
                'user_id' => Auth::id(),
                'mobile_number' => $request->mobile_number,
                'gender' => $user->type === 'tutor' ? $request->gender : null,
                'state' => $request->state,
                'city' => $request->city,
                'pincode' => $request->pincode,
                'full_address' => $request->full_address,
                'photo' => $imagePath,
            ];
            UserDetails::create($data);
            $Userdata = UserDetails::get();
            $return = ['data' => ['user_details' => $data, 'all_user_details' => $Userdata, 'status' => 'success'], 'type' => 'success'];

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Update User Details.
     * @method POST /api/user/user-details-update
     * @param Request $request
     * @return JSON
     */
    public function update(Request $request)
    {
        try {
            $user = Auth::user();

            $userDetails = UserDetails::where('user_id', $user->id)->firstOrFail();

            $userDetails->update($request->all());

            return responseMessage([
                'data' => ['user_details' => $userDetails, 'status' => 'success'],
                'message' => 'User details updated successfully.',
                'type' => 'success'
            ]);

        } catch (Exception $e) {
            return responseMessage([
                'data' => [],
                'type' => 'error',
                'errorMessage' => $e->getMessage()
            ]);
        }
    }
    

     /**
     * Delete User Details.
     * 
     * @method POST /api/user/delete-user
     * @return JSON
     */
    public function deleteUser()
    {
        try {
            $user = Auth::user();

            User::where('id',$user->id)->delete();

            return responseMessage([
                'data' => ['user' => $user, 'status' => 'success'],
                'message' => 'User has been successfully deleted.',
                'type' => 'success'
            ]);

        } catch (Exception $e) {
            return responseMessage([
                'data' => [],
                'type' => 'error',
                'errorMessage' => $e->getMessage()
            ]);
        }
    }
}

