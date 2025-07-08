<?php

namespace Modules\Authentication\Http\Controllers\Frontend;

use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Authentication\Notifications\Api\RegisterNotification;
use Modules\Authentication\Repositories\Api\AuthenticationRepository as Authentication;
use Modules\User\Entities\Client;
use Illuminate\Support\Str;
use Notification;

class AccountActivationController extends ApiController
{
    public $auth;

    function __construct(Authentication $auth)
    {
        $this->auth = $auth;
    }

    /**
     * @return int
     */
    public function getPinCode()
    {
       return Str::random(20);
    }

    public function activationView($id)
    {
        return view('authentication::frontend.auth.activation.activation-messages',compact('id'));
    }

    public function logout($id)
    {
        $student = Client::findOrFail($id);
        $student->token()->update(['token' => null]);
        optional($student->tokens())->delete();
        return redirect()->route("frontend.home");
    }

    public function resendActivationAccount($id)
    {
        
        $record = Client::where(['activation' => 'pending'])->findOrFail($id);
    
        $pin_code = $this->getPinCode();
        $record->pin_code = $pin_code;
        
        Notification::route('mail', $record->email)
        ->notify((new RegisterNotification($pin_code))->locale(locale()));
        $record->save();
        return redirect()->route('frontend.success.send.password.email');
    }

    public function activeAccount($token)
    {
        $record = Client::where(['pin_code' => $token,'activation' => 'pending'])->first();
        
        if ($record) {
            
            
            $record->activation = 'active';
            $record->save();

            return redirect()->route('frontend.profile.my-courses');
        }

        abort(404);
    }
}
