<?php

namespace Modules\Notification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use CodeHunger\SendFcmNotification\Facade\FcmNotification;
use Exception;
use Illuminate\Http\Request;
use Modules\Notification\Entities\Notification;

class NotificationController extends Controller
{

    /**
     * Display a listing of notifications.
     *
     * @url /admin/notification
     * @method GET
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $notifications = Notification::orderBy('id', 'desc')->get();
        return view('notification::index', compact('notifications'));
    }

    /**
     * Store a new notification in the database.
     *
     * @url /admin/notification/store
     * @method POST
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'type' => 'nullable|in:parent,tutor',
        ]);

        try {

            $imagePath = "";
            if ($request->hasFile('image')) {
                $imagePath = saveImage($request->file('image'), 'notification_images');
            }
            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'link' => $request->link,
                'image' => $imagePath,
                'type' => $request->type,
            ];

            Notification::create($data);

            if ($request->type === 'parent' || $request->type === 'tutor') {
                $users = User::where('type', $request->type)->with('userDetails')->get();

                foreach ($users as $user) {
                    $firebaseToken = $user->userDetails->firebase_token ?? null;
                    if ($firebaseToken) {
                        $title = $request->title;
                        $description = $request->description;
                        FcmNotification::sendNotification(notificationParameter($title, $description, $firebaseToken));
                    }
                }
            }
            return redirect()->route('admin.notification')->with('success', 'Notification created successfully.');
        } catch (Exception $e) {

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Fetch and return a specific notification for editing.
     *
     * @url /admin/notification/edit/{id}
     * @method GET
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return response()->json($notification);
    }

    /**
     * Update an existing notification in the database.
     *
     * @url /admin/notification/update/{id}
     * @method POST
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $notification = Notification::findOrFail($id);

            $request->validate([
                'update_title' => 'required|string|max:255',
                'update_description' => 'required|string',
                'update_link' => 'nullable|string',
                'update_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg'
            ]);

            $imagePath = $notification->image;

            if ($request->hasFile('update_image')) {
                if ($notification->image) {
                    deleteImage($notification->image);
                }
                $imagePath = saveImage($request->file('update_image'), 'notification_images');
            }

            $data = [
                'title' => $request->update_title,
                'description' => $request->update_description,
                'link' => $request->update_link,
                'image' => $imagePath,
            ];

            $notification->update($data);

            return redirect()->route('admin.notification')->with('success', 'Notification updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a notification from the database.
     *
     * @url /admin/notification/delete/{id}
     * @method DELETE
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $notification = Notification::findOrFail($id);

            if ($notification->image) {
                deleteImage($notification->image);
            }

            $notification->delete();

            return response()->json(['success' => 'Notification deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
