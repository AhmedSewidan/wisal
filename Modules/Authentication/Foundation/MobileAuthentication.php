<?php

namespace Modules\Authentication\Foundation;

use Modules\Authentication\Entities\OtpRequest;

trait MobileAuthentication
{
    public function generateCode()
    {
if(env("APP_ENV") == 'production')
        return rand(1000, 9999);
else
return '1111';
    }

    public function createOtp($phoneCode, $mobile)
    {
        OtpRequest::where('mobile', $mobile)
                ->where('phone_code', $phoneCode)
                ->delete();
                
        $otp = $this->generateCode();

        return OtpRequest::create([
            'otp' => $otp,
            'mobile' => $mobile,
            'phone_code' => $phoneCode,
        ]);
    }

    public function otpCheck($phoneCode, $mobile, $otp)
    {
        $request =  OtpRequest::where([
            'mobile' => $mobile,
            'otp' => $otp,
            'phone_code' => $phoneCode
        ])->first();

        // delete request if it otp true or otp is expired
        if( $request ) {
            $request->delete();

            if( !$request->is_expired )
                return true;
            
        }
        
        return false;
    }

    public static function otpCheckAndGet($phoneCode, $mobile, $otp)
    {
        $request =  OtpRequest::where(['mobile' => $mobile, 'otp' => $otp, 'phone_code' => $phoneCode])->first();
        return $request && !$request->is_expired ? $request : false;
    }
}
