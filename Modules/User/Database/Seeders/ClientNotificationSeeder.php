<?php

namespace Modules\User\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\User\Entities\Client;

class ClientNotificationSeeder extends Seeder
{
    public function run()
    {
        DB::beginTransaction();
        try {
            $client = Client::first();
            
            if(!$client) {
                echo 'No clients found';
            }

            // Insert two notifications
            $notifications = [
                [
                    'title' => __('You have a new like'),
                    'body' => 'Ahmed Sewidan ' .  __('liked your profile'),
                    'created_at' => Carbon::now()->subDays(1),
                    'updated_at' => Carbon::now()->subDays(1),
                ],
                [
                    'title' => 'Magdy ' . __('Asked to see private photos'),
                    'body' => 'Magdy abas ' .  __('Asked to see private photos'),
                    'created_at' => Carbon::now()->subDays(2),
                    'updated_at' => Carbon::now()->subDays(3),
                ],
                [
                    'title' => 'Bake ' . __('Paid for the meeting'),
                    'body' => 'Bakar ' .  __('Paid for the meeting'),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
            ];
    
            // Insert into notifications table and get the inserted IDs
            $notificationIds = [];
            foreach ($notifications as $notification) {
                $notificationIds[] = DB::table('notifications')->insertGetId($notification);
            }
            
            // Get all clients
            $clients = Client::all(['id']);
    
            // Prepare client-notification entries
            $clientNotifications = [];
    
            foreach ($clients as $client) {
                foreach ($notificationIds as $notificationId) {
                    $clientNotifications[] = [
                        'client_id' => $client->id,
                        'notification_id' => $notificationId,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }
            }
    
            // Insert into pivot table
            DB::table('client_notification')->insert($clientNotifications);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            echo json_encode( $e->getMessage() );
        }
    }
}
