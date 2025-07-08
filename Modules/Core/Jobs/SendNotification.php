<?php

namespace Modules\Core\Jobs;

use App\Tenancy\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\User\Entities\Token;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Modules\User\Entities\Notification;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        public $clientIds,
        public $title,
        public $body,
        public $data_type = 'admin',
        public $data = [],
        public $image = null,
        public $fcm_key,
    ) {}

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Tenant::find($this->tenantId)->makeCurrent();
        $clientIds = $this->clientIds;
        $title = $this->title;
        $body = $this->body;
        $data_type = $this->data_type;
        $data = $this->data;
        $image = $this->image;
        $fcmKeys = $this->fcm_key;
        $this->sendNotification(
            $clientIds,
            $title,
            $body,
            $data_type,
            $data,
            $image,
            $fcmKeys
        );
    }


    private function sendNotification($clientIds, $title, $body, $data_type = 'admin', $data = [], $image = null): void
    {
        $clientIds = (array)$clientIds;
        if (count($clientIds)) {

            $notification = Notification::create([
                'title' => $title,
                'body' => $body,
            ]);

            if ($image) {
                \Modules\Core\Traits\Attachment\Attachment::addAttachment($image, 'notifications', $notification, ['size' => 600, 'quality' => 50, 'relation' => 'image']);
            }

            $notification->clients()->attach($clientIds);

            if (Token::whereIn('client_id', $clientIds)->count()) {

                $data =
                    [
                        'id' => isset($data['id']) ? $data['id'] : null,
                        'type' => $data_type
                    ];

                Token::whereIn('client_id', $clientIds)
                    ->where('os', 'android')
                    ->chunk(999, function ($records) use ($notification, $data, $data_type) {
                        $tokens = $records->pluck('token')->toArray();
                        $this->send('android', $notification->title, $notification->body, $tokens, $data, $notification->photo);
                    });

                Token::whereIn('client_id', $clientIds)
                    ->where('os', 'ios')
                    ->chunk(999, function ($records) use ($notification, $data, $data_type) {
                        $tokens = $records->pluck('token')->toArray();
                        $this->send('ios', $notification->title, $notification->body, $tokens, $data, $notification->photo);
                    });
            }
        }
    }


    private function send($platform, $title, $body, $tokens, $data = [], $imageUrl = null, $sound = 'on')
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
                $this->sendMulticast($platform, $title, $body, $tokens, $data, $imageUrl, $sound);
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

            $fcmKeys = $this->fcm_key;
            
            // Use the array $this->serviceAccount instead of the path
            $credentials = new ServiceAccountCredentials(
                ['https://www.googleapis.com/auth/cloud-platform'],
                $fcmKeys
            );

            $response = Http::withToken($credentials->fetchAuthToken()['access_token'])
                ->post("https://fcm.googleapis.com/v1/projects/{$fcmKeys['project_id']}/messages:send", $messageData);

            // Check the response status and log it
            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            return $body;
        } catch (\Exception $e) {
        }
    }


    private function sendMulticast($platform, $title, $body, $tokens, $data, $imageUrl, $sound)
    {
        foreach (array_chunk($tokens, 500) as $tokenBatch) {
            foreach ($tokenBatch as $token) {
                $this->send($platform, $title, $body, [$token], $data, $imageUrl, $sound);  // Send to individual tokens
            }
        }
    }
}
