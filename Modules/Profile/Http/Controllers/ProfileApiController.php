<?php

namespace Modules\Profile\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Subject\Entities\Subject;
use Modules\Tutor\Entities\TutorClass;
use Modules\User\Entities\UserDetails;
use Modules\Division\Entities\Division;
use Modules\Parent\Entities\ParentKids;
use Modules\Tutor\Entities\TutorSubject;
use Illuminate\Support\Facades\Validator;

class ProfileApiController extends Controller
{
    /**
     * Get profile Data
     *
     * @return Renderable
     * @method GET/api/profile/get
     * @return JSON
     */
    public function show()
    {

        $user = Auth::user();
        $data = [];

        if ($user->type === 'admin') {
            $data = [
                'user' => $user,
                'user_details' => $user->userDetails,
                'all_user' => User::get(),
                'all_user_details' => UserDetails::get(),
                'parent_kids' => ParentKids::get(),
                'tutor_classes' => TutorClass::get(),
                'tutor_subjects' => TutorSubject::get(),
                'all_classes' => Division::get(),
                'all_subjects' => Subject::get(),
            ];
        } elseif ($user->type === 'parent') {
            // Show parent-specific data
            $data = [
                'user' => $user,
                'user_details' => $user->userDetails,
                'parent_kids' => ParentKids::with('divisions')->where('user_id', $user->id)->get(),
                'all_classes' => Division::get(),
                'all_subjects' => Subject::get(),
            ];
        } elseif ($user->type === 'tutor') {
            // Show tutor-specific data
            $data = [
                'user' => $user,
                'user_details' => $user->userDetails,
                'tutor_classes' => TutorClass::with('division')->where('user_id', $user->id)->get(),
                'tutor_subjects' => TutorSubject::with('subject')->where('user_id', $user->id)->get(),
                'all_classes' => Division::get(),
                'all_subjects' => Subject::get(),
            ];
        }

        $return = ['data' => ['user' => $data, 'status' => 'success'], 'type' => 'success'];
        return responseMessage($return);

    }

    /**
     * Profile Update
     *
     * @return Renderable
     * @method POST/api/profile/update
     */
    public function update(Request $request)
    {
        // Authenticated user
        $user = $request->user();

        if ($user) {
            // Validate the input
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'mobile_number' => 'nullable|string|max:20',
                'state' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:255',
                'pincode' => 'nullable|string|max:10',
                'full_address' => 'nullable|string|max:255',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'avatar_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            // Update user's basic info
            $user->update($request->only('name'));

            // Update UserDetail
            $userDetail = UserDetails::where('user_id', $user->id)->first();
            $userDetail->update($request->only('mobile_number', 'state', 'city', 'pincode', 'full_address'));

            // Handle photo upload
            if ($request->hasFile('photo')) {
                $currentPhoto = $userDetail->photo;

                $imageName = time() . bin2hex(random_bytes(5)) . '.' . $request->photo->extension();
                $request->photo->move(public_path('userphoto/image'), $imageName);
                $imagePath = url('userphoto/image/' . $imageName);

                // Delete the old photo if it exists
                if ($currentPhoto) {
                    unlink(public_path('userphoto/image/' . basename($currentPhoto)));
                }

                $userDetail->photo = $imagePath;
                $userDetail->save();
            }

            if ($request->hasFile('avatar_image')) {

                $currentAvatar = $userDetail->avatar_image;

                $imageName = time() . bin2hex(random_bytes(5)) . '.' . $request->avatar_image->extension();
                $request->avatar_image->move(public_path('user_avatar_image/image'), $imageName);
                $imagePath = url('user_avatar_image/image/' . $imageName);

                // Delete the old photo if it exists
                if ($currentAvatar) {
                    unlink(public_path('user_avatar_image/image/' . basename($currentAvatar)));
                }

                $userDetail->avatar_image = $imagePath;
                $userDetail->save();

            }

            $data = [
                'user' => $user,
                'user_details' => $user->userDetails,
            ];

            $return = ['data' => ['message' => 'User data updated successfully', 'user' => $data, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        }
        return response()->json(['error' => 'Unauthorized'], 403);
    }
}
