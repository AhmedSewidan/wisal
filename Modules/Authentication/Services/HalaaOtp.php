<?php

namespace Modules\Authentication\Services;

use GuzzleHttp\RequestOptions;
use GuzzleHttp\Client;

class HalaaOtp
{
    private $accessToken,$url;

    function __construct()
    {
        $this->accessToken = env("WS_ACCESS_TOKEN","");
        $this->url = 'https://wesal.halaa.tech';
    }

    public function sendOtp($phone, $message)
    {
        $client = new Client();

        $params = [
            RequestOptions::HEADERS => [
                'Accept' => 'application/json'
            ],
        ];

        $params[RequestOptions::JSON] = [
            'auth' => $this->accessToken,
            'number' => $phone,
            'message' => $message,
        ];

        try {

            $client->get("{$this->url}/send-whatsapp-message", $params);

        } catch (\GuzzleHttp\Exception\ClientException $e) {

            logger()->error($e->getMessage());
        }
    }

}
