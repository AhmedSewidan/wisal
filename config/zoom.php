<?php

return [
    'account_id' => "HGA2olYKRCqugBBsh8Jisg",
    'api_key' => "bEBLZnnhTMup1fC2JLQvA",
    'api_secret' => "pUXDJws7vXZFfCB6M0j0Mv5xzlx6EhLt",
    'front_api_key' => 'uyGs4pBKSZ6rLMiRQuzQ',
    'front_api_secret' => 'vjbNwyJPgs4iBrU38xxxJOZmPBW3SCRj',
    'web_hook_secret' => 'RtrP7t8vSBanInb-WwyINA',
    'base_url' => 'https://api.zoom.us/v2/',
    'token_life' => 60 * 60 * 24 * 7, // In seconds, default 1 week
    'authentication_method' => 'server-to-server', // Only jwt compatible at present but will add OAuth2
    'max_api_calls_per_request' => '5', // how many times can we hit the api to return results for an all() request
    "timezone" => "Asia/Riyadh"
];
