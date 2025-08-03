<?php

namespace Modules\Video\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Modules\Video\Entities\Video;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Video\Entities\UserVideo;

class VideoApiController extends Controller
{

    /**
     * Get Video Data
     *
     * @return Renderable
     * @method GET/api/video/get
     */
    public function getVideoData()
    {
        try {
            $video = Video::get();
            $return = ['data' => ['video' => $video, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Update Watch Status of Video
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     * @method POST /api/video/watched
     */
    public function updateWatched(Request $request)
    {
        $request->validate([
            'video_id' => 'required|exists:videos,id',
            'watch' => 'required|in:watched,notwatched',
        ]);

        try {
            $video = Video::find($request->video_id);

            $data = [
                'is_watched' => $request->watch,
            ];

            $video->update($data);

            $return = ['data' => ['video' => $video, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Update Watch Status of Video
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     * @method POST /api/video/update-status
     */
    public function updateStatus(Request $request)
    {
        try {
            $request->validate([
                'video_id' => 'required|exists:videos,id',
                'is_watched' => 'required|in:watched,notwatched',
            ]);
            
            $userVideo = UserVideo::where('video_id', $request->video_id)->where('user_id', Auth::user()->id)->first();

            if($userVideo) {
                $userVideo->update([
                    'is_watched' => $request->is_watched,
                ]);
            } else {
                UserVideo::Create([
                    'user_id' => Auth::user()->id,
                    'video_id' => $request->video_id,
                    'is_watched' => $request->is_watched
                ]);
            }
            $userVideo = UserVideo::where('user_id', Auth::user()->id)->with('video')->get();

            $return = ['data' => ['video' => $userVideo, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
