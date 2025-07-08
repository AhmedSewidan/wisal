<?php

namespace Modules\Transaction\Ws\OTP;

trait SendOtp
{
    private $otpRoute = "ws/send-message";

    public function sendOtp(string $OTP, string $phone, $footer = null)
    {

        return $this->post($this->otpRoute, [
            'message' => $OTP,
            'mobile_number' => $phone,
            'footer' => $footer,
        ]);
    }
}
