<?php

namespace Modules\Video\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Video\Entities\Video;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param Request $request
     * @return Renderable
     * @method GET /video
     */
    public function index(Request $request)
    {
        try {
            $videos = Video::all();
            return view('video::video.index', compact('videos'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     * @method POST /video/store
     */
    public function store(Request $request): RedirectResponse
    {
        try {

            $request->validate([
                'title' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'video_file' => 'nullable|file|mimes:mp4,mov,avi,flv|max:20480', // max 20MB
                'video_link' => 'nullable|url',
                'thumbnail_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'user_type' => 'required|in:parent,tutor,guest',
            ]);

            // Check if both video_file and video_link are provided
            if ($request->hasFile('video_file') && $request->filled('video_link')) {
                return back()->withErrors(['error' => 'You can either upload a video file or provide a video link, not both.'])->withInput();
            }


            if ($request->hasFile('video_file')) {
                $VideoPath = saveImage($request->video_file, 'Videos');
                $Videolink = "";
            } elseif ($request->filled('video_link')) {
                $Videolink = $request->video_link;
                $VideoPath = "";
            } else {
                $Videolink = "";
                $VideoPath = "";
            }

            $ThumbnailImagePath = "";
            if ($request->hasFile('thumbnail_image')) {
                $ThumbnailImagePath = saveImage($request->thumbnail_image, 'Thumbnails');
            }

            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'video_file_path' => $VideoPath,
                'video_link' => $Videolink,
                'thumbnail_image' => $ThumbnailImagePath,
                'user_type' => $request->user_type,
            ];

            Video::create($data);

            return redirect()->route('video.index')->with('success', 'Video created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @param Request $request
     * @return JSON
     * @method GET /video/edit/{id}
     */
    public function edit($id)
    {
        try {
            $video = Video::find($id);
            return $video;
        } catch (Exception $e) {
            return redirect()->route('video.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param Request $request
     * @return Renderable
     * @method PUT/video/update/{id}
     */
    public function update(Request $request, $id): RedirectResponse
    {
        try {

            $request->validate([
                'title' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'video_file' => 'nullable|file|mimes:mp4,mov,avi,flv|max:20480', // max 20MB
                'video_link' => 'nullable|url',
                'thumbnail_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'user_type' => 'required|in:parent,tutor,guest',
            ]);

            if ($request->hasFile('video_file') && $request->filled('video_link')) {
                return back()->withErrors(['error' => 'You can either upload a video file or provide a video link, not both.'])->withInput();
            }

            $video = Video::findOrFail($id);

            if ($request->hasFile('video_file')) {
                if ($video->video_file_path != "") {
                    deleteImage($video->video_file_path);
                }
                $VideoPath = saveImage($request->video_file, 'Videos');
                $Videolink = "";
            } elseif ($request->filled('video_link')) {
                if ($video->video_file_path != "") {
                    deleteImage($video->video_file_path);
                }
                $Videolink = $request->video_link;
                $VideoPath = "";
            } else {
                $Videolink = $video->video_link;
                $VideoPath = $video->video_file_path;
            }

            $ThumbnailImagePath = "";
            if ($request->hasFile('thumbnail_image')) {
                if ($video->thumbnail_image) {
                    deleteImage($video->thumbnail_image);
                }
                $ThumbnailImagePath = saveImage($request->thumbnail_image, 'Thumbnails');
            }


            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'video_file_path' => $VideoPath,
                'video_link' => $Videolink,
                'thumbnail_image' => $ThumbnailImagePath,
                'user_type' => $request->user_type,
            ];

            $video->update($data);

            return redirect()->route('video.index')->with('success', 'Video updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     * @method DELETE /video/delete/{id}
     */
    public function destroy($id)
    {
        try {
            $video = Video::findOrFail($id);
            if ($video->video_file_path != "") {
                deleteImage($video->video_file_path);
            }
            if ($video->thumbnail_image) {
                deleteImage($video->thumbnail_image);
            }
            $video->delete();
            return response()->json(['success' => 'Video deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
