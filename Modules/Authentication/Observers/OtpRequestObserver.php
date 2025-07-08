<?php
  
namespace Modules\Authentication\Observers;
  
use IlluminateAgnostic\Collection\Support\Carbon;
use Modules\Authentication\Entities\OtpRequest;
use Modules\Transaction\Integration\Whatsapp\Whatsapp;
use Modules\Transaction\Services\SMS\SMS;
use Setting;
  
class OtpRequestObserver
{
  
    private function getOtp()
    {
        return rand(1000,9999);
    }
    /**
     * Handle the OtpRequest "created" event.
     *
     * @param  \Modules\Authentication\Entities\OtpRequest  $request
     * @return void
     */
    public function creating(OtpRequest $request)
    {
        $request->otp = $this->getOtp();
    }
  
    /**
     * Handle the OtpRequest "created" event.
     *
     * @param  \Modules\Authentication\Entities\OtpRequest  $request
     * @return void
     */
    public function created(OtpRequest $request)
    {
        $this->sendOtp($request->phone_code,$request->mobile, $request->otp);
    }
  
    /**
     * Handle the OtpRequest "updating" event.
     *
     * @param  \Modules\Authentication\Entities\OtpRequest  $request
     * @return void
     */
    public function updating(OtpRequest $request)
    {
        $request->otp = $this->getOtp();
        $request->updated_at = Carbon::now()->toDateTimeString();
    }
  
    /**
     * Handle the OtpRequest "updated" event.
     *
     * @param  \Modules\Authentication\Entities\OtpRequest  $request
     * @return void
     */
    public function updated(OtpRequest $request)
    {
        $this->sendOtp($request->phone_code,$request->mobile, $request->otp);
    }

    private  function sendOtp($phoneCode,$mobile,$otp)
    {
        if($phoneCode == '20'){
            $phone = $phoneCode . ((int)$mobile);
        }else{
            $phone = $phoneCode . $mobile;
        }

        switch(Setting::get('auth.login_with')){
            case "mobile_otp_sms":
                if(Setting::get('sms_otp_balance') > 0){
                    Setting::set('sms_otp_balance' , (Setting::get('sms_otp_balance') - 1));
                    (new SMS)->send($phone,$otp);
                }
                break;
            default;
                (new Whatsapp)->SendOtp($phone,$otp);
                break;
        }
    }
  
}