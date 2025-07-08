<?php

namespace Modules\Core\Traits;


use Modules\User\Entities\Notification;
use Modules\User\Entities\Token;
use Setting;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;

trait NotificationHelper
{
    static function sendNotification($notifierIds, $title, $body, $data_type = 'general', $data = []): void
    {
        $notifierIds = (array)$notifierIds;

        if (count($notifierIds)) {

            $notification = Notification::create([
                'title' => $title,
                'body' => $body,
            ]);

            $notification->clients()->attach($notifierIds);

            if (Token::whereIn('client_id', $notifierIds)->count()) {

                $data =
                    [
                        'id' => isset($data['id']) ? $data['id'] : null,
                        'type' => $data_type
                    ];

                Token::whereIn('client_id', $notifierIds)
                    ->where('os', 'android')
                    ->chunk(999, function ($records) use ($notification, $data, $data_type) {

                        $tokens = $records->pluck('token')->toArray();
                        self::send('android', $notification->title, $notification->body, $tokens, $data, $notification->photo);
                    });

                Token::whereIn('client_id', $notifierIds)
                    ->where('os', 'ios')
                    ->chunk(999, function ($records) use ($notification, $data, $data_type) {

                        $tokens = $records->pluck('token')->toArray();
                        self::send('ios', $notification->title, $notification->body, $tokens, $data, $notification->photo);
                    });
                
                //TODO
                // Token::whereIn('client_id', $clientIds)
                //     ->where('os', 'site')
                //     ->chunk(999, function ($records) use ($notification, $data, $data_type) {
                //         $tokens = $records->pluck('token')->toArray();
                //         $this->send('site', $notification->title, $notification->body, $tokens, $data, $notification->photo);
                //     });
            }
        }
    }


    static function send($platform, $title, $body, $tokens, $data = [], $imageUrl = null, $sound = 'on')
    {
        try {
            $messageData = [
                'message' => [
                    'notification' => [
                        'title' => $title,
                        'body'  => $body,
                    ],
                    'data' => $data
                ],
            ];

            // Use token for single device or create multiple requests for multiple tokens
            if (count($tokens) === 1) {
                $messageData['message']['token'] = $tokens[0];  // Single device
            } else {
                // Send to multiple devices (multicast)
                self::sendMulticast($platform, $title, $body, $tokens, $data, $imageUrl, $sound);
                return;
            }

            if ($platform === 'ios') {
                $messageData['message']['apns'] = [
                    'headers' => [
                        'apns-priority' => '10',
                    ],
                    'payload' => [
                        'aps' => [
                            'sound' => 'default',
                            'badge' => 0,
                        ],
                    ],
                ];
            } elseif ($platform === 'android') {
                $messageData['message']['android'] = [
                    'priority' => 'high',
                    'notification' => [
                        'icon' => 'launcher_icon',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    ],
                ];
            }

            // $fcmKeys = Setting::get('fcm_key');
            // // Use the array $this->serviceAccount instead of the path
            // $credentials = new ServiceAccountCredentials(
            //     ['https://www.googleapis.com/auth/cloud-platform'],
            //     $fcmKeys
            // );

            // $response = Http::withToken($credentials->fetchAuthToken()['access_token'])
            //     ->post("https://fcm.googleapis.com/v1/projects/{$fcmKeys['project_id']}/messages:send", $messageData);

            // // Check the response status and log it
            // $statusCode = $response->getStatusCode();
            // $body = json_decode($response->getBody(), true);

            return $body;
        } catch (\Exception $e) {
        }
    }


    static function sendMulticast($platform, $title, $body, $tokens, $data, $imageUrl, $sound)
    {
        foreach (array_chunk($tokens, 500) as $tokenBatch) {
            foreach ($tokenBatch as $token) {
                static::send($platform, $title, $body, [$token], $data, $imageUrl, $sound);  // Send to individual tokens
            }
        }
    }
}
