<?php
namespace Modules\Transaction\Integration\Whatsapp\Requests;

Trait SendMessage
{
    private $Route = "messages";
    
    public function sendMessage()
    {
        return $this->post(
            "{$this->Route}",
            [
                'Authorization' => "Bearer {$this->Authorization_token}",
                'Content-Type' => 'application/json',
            ],
            [
                'messaging_product' => 'whatsapp',
                'type' => 'template',
                'to' => '201015737465',
                'template' => [
                    'name' => 'aldaheh_verification_code',
                    'language' => [
                        'code' => 'en_US'
                    ],
                ],
            ]
        );
    }
}
