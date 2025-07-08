<?php

namespace Modules\Transaction\Services\SMS;

class SMS
{
    private function unifonic($to, $message)
    {
        $url = 'http://api.unifonic.com/rest/Messages/Send';
        $push_payload = array(
            "AppSid" => "",
            "Recipient" => '2' . $to,
            "Body" => $message
        );

        $rest = curl_init();
        curl_setopt($rest, CURLOPT_URL, $url);
        curl_setopt($rest, CURLOPT_POST, 1);
        curl_setopt($rest, CURLOPT_POSTFIELDS, $push_payload);
        curl_setopt($rest, CURLOPT_SSL_VERIFYPEER, false);  //disable ssl .. never do it online
        curl_setopt($rest, CURLOPT_HTTPHEADER,
            array(
                "Content-Type" => "application/x-www-form-urlencoded"
            ));
        curl_setopt($rest, CURLOPT_RETURNTRANSFER, 1); //by ibnfarouk to stop outputting result.
        $response = curl_exec($rest);
        return $response;
    }


    private function smsMisrOTP($to, $otp)
    {
        $message = 'كود التحقق الخاص بك هو ';
        $message .= $otp;
        $message .= '
';
        $message .= request()->mobile_code;

        $url = 'https://smsmisr.com/api/SMS/?';
        $push_payload = array(
            "environment" => 1,
            "username" => "05f1e261bc04ad4183de1af76cd686ec942b3e7424fb00590d9d83e00164f3b6",
            "password" => "7508d211ca5fe614f6276a9b5126b4605641e8030a3f25fe472b3c70190e4df1",
            "sender" => "c18b240ff3c7daffa20424a2a48dcad48500cd29f8f4b7131c6f895504bb2c96",
            "mobile" => $to,
            "language" => 2,
            "message" => $message,
        );

        $rest = curl_init();
        curl_setopt($rest, CURLOPT_URL, $url.http_build_query($push_payload));
        curl_setopt($rest, CURLOPT_POST, 1);
        curl_setopt($rest, CURLOPT_RETURNTRANSFER, 1);
        $response = curl_exec($rest);
        curl_close($rest);

        return $response;
    }


    private function smsbox($to, $message)
    {
        $url = 'https://smsbox.com/SMSGateway/Services/Messaging.asmx/Http_SendSMS?';
        $to = is_array($to) ? $to : (array)$to;

        $addTwo = function ($number) {
            return '965' . $number;
        };

        $to = array_map($addTwo, $to);

        $push_payload = array(
            "username" => "alqalaa",
            "password" => "remas1988",//01000000
            "customerid" => '2985',
            "senderText" => 'SMSBOX.COM',
            "recipientNumbers" => implode(',',$to),
            "messageBody" => $message,
            "defdate" => '',
            "isBlink" => false,
            "isFlash" => false,
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url.http_build_query($push_payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($ch);
        curl_close($ch);
        $result = (array)simplexml_load_string($result);

        info('message:'.$message);
        info('to:'.implode(',',$to));
        info('result:');
        info($result);
        info('**********************');
        
        if($result['Result'] == 'false'){
            info('sms provider result false');
            return [
                'server_response' => 'error',
            ];
        }

        return $result;
    }

    public function send($to, $message, $provider = 'smsmisrotp')
    {
        switch ($provider) {
            case'smsmisrotp':
                return $this->smsMisrOTP($to, $message);
                break;
            case'unifonic':
                return $this->unifonic($to, $message);
                break;
            case'smsbox':
                return $this->smsbox($to, $message);
                break;
            case 'rml_connect':
                return (new SmsRmlConnect)->send($to,$message);
                break;
            default:
                return 'mismatch provider';
                break;
        }
    }
}
