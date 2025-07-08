<?php
  
namespace Modules\User\Observers;
  
use Modules\User\Entities\Client as Student;
  
class ClientObserver
{
    
    /**
     * Handle the Client "created" event.
     *
     * @param  \Modules\User\Entities\Client  $client
     * @return void
     */
    public function created(Student $client)
    {
        //
    }
}