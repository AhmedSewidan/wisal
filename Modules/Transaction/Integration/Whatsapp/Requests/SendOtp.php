<?php
namespace Modules\Transaction\Integration\Whatsapp\Requests;

use Modules\Transaction\Ws\WsSender;

Trait SendOtp
{
    public function SendOtp($phone,$otp)
    {
        $message = "الرقم السري للدخول لمنصة";
        $message .= "mdtech";
        $message .= " هو ";
        $message .= " $otp ";
        $message .= " \n";
        $message .= " نرجو تجاهل الرسالة في حال لم يتم طلب الرقم";
        $message .= " \n";
        $message .= " (هذا الرقم غير مخصص للرد)";

        (new WsSender)->sendOtp($message, $phone);
    }
}
