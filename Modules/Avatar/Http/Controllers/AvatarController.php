<?php

namespace Modules\Avatar\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Modules\Avatar\Entities\Avatar;
use App\Http\Controllers\Controller;

class AvatarController extends Controller
{

    /**
     * Display a listing of the avatars.
     *
     * @url /admin/avatar
     * @method GET
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $avatars = Avatar::orderBy('id', 'desc')->get();
        return view('avatar::index', compact('avatars'));
    }

    /**
     * Store a new avatar in the database.
     *
     * @url /admin/avatar/store
     * @method POST
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'avatar_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        try {

            $avatarPath = "";
            if ($request->hasFile('avatar_image')) {
                $avatarPath = saveImage($request->file('avatar_image'), 'avatar_image');
            }

            $data = [
                'title' => $request->title,
                'avatar_image' => $avatarPath,
            ];

            Avatar::create($data);

            return redirect()->route('admin.avatar')->with('success', 'Avatar created successfully.');
        } catch (Exception $e) {

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Get details of a specific avatar for editing.
     *
     * @url /admin/avatar/edit/{id}
     * @method GET
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        $avatar = Avatar::findOrFail($id);
        return response()->json($avatar);
    }

    /**
     * Update a specific avatar in the database.
     *
     * @url /admin/avatar/update/{id}
     * @method POST
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $avatar = Avatar::findOrFail($id);

            $request->validate([
                'update_title' => 'required|string|max:255',
                'update_avatar_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);

            $avatarImagePath = $avatar->avatar_image;

            if ($request->hasFile('update_avatar_image')) {
                if ($avatar->avatar_image) {
                    deleteImage($avatar->avatar_image);
                }
                $avatarImagePath = saveImage($request->update_avatar_image, 'avatar_image');
            }

            $data = [
                'title' => $request->update_title,
                'avatar_image' => $avatarImagePath,
            ];

            $avatar->update($data);

            return redirect()->route('admin.avatar')->with('success', 'Avatar updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a specific avatar from the database.
     *
     * @url /admin/avatar/delete/{id}
     * @method DELETE
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {

        try {
            $avatar = Avatar::findOrFail($id);

            if ($avatar->avatar_image) {
                deleteImage($avatar->avatar_image);
            }
            $avatar->delete();
            return response()->json(['success' => 'Avatar deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

    }
}



