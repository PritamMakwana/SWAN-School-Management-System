<?php

namespace Modules\User\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Routing\Controller;
use Modules\Tutor\Entities\TutorClass;
use Modules\Parent\Entities\ParentKids;
use Modules\Tutor\Entities\TutorSubject;
use Illuminate\Contracts\Support\Renderable;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     * @method GET
     * @url /users/{type}
     */
    public function index($type = 'parents')
    {
        try {

            if ($type === 'teachers') {
                $type = "tutor";
            } else if ($type === 'parents') {
                $type = "parent";
            } else {
                abort(404);
            }

            $users = User::with('userDetails')->whereType((string) $type)->get();
            return view('user::index', compact('users', 'type'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the specified parent details.
     *
     * This method retrieves a user's details along with their associated children (kids) and their divisions.
     *
     * @param int $id The ID of the user whose details are to be shown.
     * @return Renderable Returns the view with the user and kids details.
     * @method GET
     * @url /users/parent-details/{id}
     */
    public function parentDetailShow($id)
    {

        $user = User::with('userDetails')->findOrFail($id);
        if ($user->userDetails) {
            $kids = ParentKids::with('divisions')->where('user_id', $user->userDetails->user_id)->get();
            return view('user::parent-details', compact('user', 'kids'));
        } else {
            return redirect()->route('user.index', ['type' => 'parents'])->with('error', 'User details not found.');
        }
    }

    /**
     * Show the specified tutor details.
     *
     * This method retrieves a tutor's details along with the classes and subjects they are associated with.
     *
     * @param int $id The ID of the user whose tutor details are to be shown.
     * @return Renderable Returns the view with the tutor's details, classes, and subjects.
     * @method GET
     * @url /users/turor-details/{id}
     */
    public function turorDetailShow($id)
    {
        $user = User::with('userDetails')->findOrFail($id);
        if ($user->userDetails) {
            $tutorClasses = TutorClass::where('user_id', $user->id)->with('division')->get();
            $tutorSubjects = TutorSubject::where('user_id', $user->id)->with('subject')->get();

            return view('user::tutor-details', compact('user', 'tutorClasses', 'tutorSubjects'));
        } else {
            return redirect()->route('user.index', ['type' => 'teachers'])->with('error', 'User details not found.');
        }
    }
}
