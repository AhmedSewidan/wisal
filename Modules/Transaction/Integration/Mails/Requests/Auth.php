<?php
namespace Modules\Transaction\Integration\Mails\Requests;

Trait Auth
{
    private $Route = "auth";
    
    public function sendForgetPasswordOtp($email,$code)
    {
        return $this->post("{$this->Route}/send-otp",[
            'email' => $email,
            'code' => $code,
            'from_email' => "tet@test.com",
            'from_name' => 'test',
        ]);
    }
}
