<?php

namespace CodeHunger\SendFcmNotification\Utility;

use Exception;
use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Storage;
use Modules\Notification\Entities\ManageNotification;

class SendFcmNotificationHelper
{

    /**
     * Sends a Firebase Cloud Messaging (FCM) notification to a specific device.
     *
     * @param string $title The title of the notification.
     * @param string $description The body/content of the notification.
     * @param string $fbToken The Firebase token of the recipient device.
     *
     * @return void
     *
     * @throws Exception If an error occurs during the notification sending process.
     */
    public function sendNotification($dataArray)
    {
        try {


            ManageNotification::create([
                'from_user_id' => $dataArray['from_user_id'] ?? '',
                'to_user_id' => $dataArray['to_user_id'] ?? '',
                'title' => $dataArray['title'],
                'description' => $dataArray['description'],
            ]);

            $projectId = 'swan-2d56b';
            $credentialsFilePath = Storage::path('firebase-json/firebase-file.json');
            $client = new GoogleClient();
            $client->setAuthConfig($credentialsFilePath);
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
            $client->refreshTokenWithAssertion();
            $token = $client->getAccessToken();

            $access_token = $token['access_token'];

            $headers = [
                "Authorization: Bearer $access_token",
                'Content-Type: application/json'
            ];

            $data = [
                "message" => [
                    "token" => $dataArray['fcm_token'],
                    "notification" => [
                        "title" => $dataArray['title'],
                        "body" => $dataArray['description'],
                    ],
                ]
            ];
            $payload = json_encode($data);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send");
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_VERBOSE, true);
            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
