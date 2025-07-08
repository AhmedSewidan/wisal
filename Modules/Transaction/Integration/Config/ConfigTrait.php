<?php

namespace Modules\Transaction\Integration\Config;

use GuzzleHttp\RequestOptions;
use GuzzleHttp\Client;
use Modules\Transaction\Integration\Config\ResponseHandler;

trait ConfigTrait
{
    private $url;

    private function request($type, $action, $headers, $data)
    {
        $client = new Client();

        $headers['Accept'] = 'application/json';

        $params = [
            RequestOptions::HEADERS => $headers
        ];

        switch ($type) {
            case 'get':
            case 'post':
                $params[RequestOptions::JSON] = $data;
                break;
        }

        try {
            $res = $client->$type("{$this->url}/{$action}", $params);

            return new ResponseHandler($res);

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            info($e);
            return new ResponseHandler($e,'error');
        }
    }

    protected function post($action, $headers, $data = [])
    {
        return $this->request('post', $action,$headers, $data);
    }

    protected function get($action, $headers, $data = [])
    {
        return $this->request('get', $action,$headers, $data);
    }
}
