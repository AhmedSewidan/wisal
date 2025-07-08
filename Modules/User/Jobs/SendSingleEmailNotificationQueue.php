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

        

class SendSingleEmailNotificationQueue implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $title,$body,$email;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($email,$title,$body)
    {
        $this->title = $title;
        $this->body = $body;
        $this->email = $email;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        
        Notification::route('mail',$this->email)->notify((new NotificationMail($this->title,$this->body)));
    }
}
