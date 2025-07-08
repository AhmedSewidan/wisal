<?php

namespace Modules\User\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\User\Notifications\NotificationMail;
use Modules\User\Entities\Client;
use Notification;

        

class SendEmailNotificationQueue implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $title,$body,$notifierIds;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($title,$body,$notifierIds)
    {
        $this->title = $title;
        $this->body = $body;
        $this->notifierIds = $notifierIds;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Client::where(function($query) { 

            if($this->notifierIds && is_array($this->notifierIds)){
                $query->whereIn('id', $this->notifierIds);
            }

        })->chunk(50, function ($query){
            
            $notifiers = $query->pluck('email')->toArray();

            foreach($notifiers as $mail){

                SendSingleEmailNotificationQueue::dispatch($mail,$this->title,$this->body);
            }
        });

    }
}
