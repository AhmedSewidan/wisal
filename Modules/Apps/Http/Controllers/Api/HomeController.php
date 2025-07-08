<?php

namespace Modules\Apps\Http\Controllers\Api;

use Modules\Apps\Http\Requests\Api\ContactUsRequest;
use Modules\Apps\Entities\Contact;
use Notification;

class HomeController extends ApiController
{
    public function contactus(ContactUsRequest $request)
    { 
        // Notification::route('mail', )
        // ->notify((new ContactUsNotification($request))->locale(locale()));
        $model = Contact::create($request->validated());
        if($request->has('files') && is_array($request->files)){
            foreach ($request->files as $requestFile){
                $model->addMedia($requestFile)->toMediaCollection("files");
            }
        }
        
        return $this->response([]);
    }
}
