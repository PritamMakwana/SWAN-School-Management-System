<?php

namespace App\Comments;

use App\Models\User;
use Carbon\Carbon;
use Exception;
use Mail;
use Modules\Certificate\Entities\CommentsModel;
use Modules\DuplicateCertificate\Entities\DuplicateComment;

class Comments
{

    /**
     * This function is used to save the comment into the database
     * @return void
     * @param $comment, $certificateId, $userId
     */
    public function saveComment($comment, $certificateId, $userId)
    {
        try {
            $commentDetails = CommentsModel::create([
                'comment' => $comment,
                'certificate_id' => $certificateId,
                'user_id' => $userId,
            ]);
            $this->sendCommentMail($certificateId, $userId, $commentDetails);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to get the comments from the comments table
     * @return Json
     * @param $certificateId
     */

    public function getComments($id)
    {
        try {
            return CommentsModel::with('user')->where('certificate_id', $id)->get();
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to save the comment into the database
     * @return void
     * @param $comment, $certificateId, $userId
     */
    public function saveDuplicateCertificateComment($comment, $certificateId, $userId)
    {
        try {
            $commentDetails = DuplicateComment::create([
                'comment' => $comment,
                'duplicate_certificate_id' => $certificateId,
                'user_id' => $userId,
            ]);
            $this->sendCommentMail($certificateId, $userId, $commentDetails);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to get the comments from the comments table
     * @return Json
     * @param $certificateId
     */

    public function getDuplicateCertificateComments($id)
    {
        try {
            return DuplicateComment::with('user')->where('duplicate_certificate_id', $id)->get();
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to generate the comments E-Mail
     * E-Mail will be sent to all the recipients of the Certificate
     */

    public function sendCommentMail($certificateId, $userId, $comment)
    {
        try {
            $comments = CommentsModel::with('user')->where('certificate_id', $certificateId)->get();
            $userDetails = User::select('name')->where('id', $userId)->firstOrFail();
            $recipients = [];
            foreach ($comments as $items) {
                if ($items['user']['id'] != $userId) {
                    if (!in_array($items['user']['email'], $recipients)) {
                        $recipients[] = $items['user']['email'];
                    }
                }
            }
            if (empty($recipients)) {
                return;
            }
            $details = [
                'comment_from' => $userDetails['name'],
                'comment' => $comment['comment'],
                'date_time' => Carbon::createFromTimeString($comment['created_at'])->format('d M y g:i a'),
            ];
            foreach ($recipients as $items) {
                Mail::send('emails.commentEmail', compact('details'), function ($message) use ($items) {
                    $message->to($items)->subject('New Comment Added In Certificate');
                });
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
