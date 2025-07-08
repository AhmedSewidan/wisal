<?php

namespace Modules\Transaction\Services\Whatsapp;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache; // Or use your preferred storage method
use Propaganistas\LaravelPhone\PhoneNumber;
use Settings;

class WhatsAppTokenService
{
       public function refreshToken()
       {
              $client = new Client();

              $response = $client->get('https://graph.facebook.com/v20.0/oauth/access_token', [
                     'query' => [
                            'grant_type' => 'fb_exchange_token',
                            'client_id' => env('WHATSAPP_CLIENT_ID'),
                            'client_secret' => env('WHATSAPP_CLIENT_SECRET'),
                            'fb_exchange_token' => Settings::get('facebook_access_token') ?? env("WHATSAPP_TOKEN"),
                     ],
              ]);

              $newToken = json_decode($response->getBody()->getContents(), true)['access_token'];

              // Store the new token securely (in cache or database)
              settings()->set('facebook_access_token', $newToken);

              return $newToken;
       }

       public function sendAppointmentTicket($clientPhone,$clientName,$date,$time,$appointmentId,$branchImageUrl,$branchLocation,$branchWorkDesc,$ticketUrl,$locationUrl)
       {
              if(!Settings::get('facebook_access_token')){
                     $this->refreshToken();
              }
              $clientPhone = ltrim((new PhoneNumber($clientPhone, 'SA'))->formatE164(), '+');
              $client = new Client();

              $templateVars = [
                     ['type' => 'text', 'text' => $clientName],
                     ['type' => 'text', 'text' => Carbon::parse($date)->format('d/m')],
                     ['type' => 'text', 'text' => Carbon::parse($time)->format('h:i A')],
                     ['type' => 'text', 'text' => $appointmentId],
                     ['type' => 'text', 'text' => $branchLocation],
                     ['type' => 'text', 'text' => $branchWorkDesc],
                     ['type' => 'text', 'text' => $ticketUrl],
                     ['type' => 'text', 'text' => $locationUrl]
              ];

              $response = $client->post('https://graph.facebook.com/v20.0/'.env("WHATSAPP_FROM_PHONE_NUMBER_ID").'/messages', [
                     'headers' => [
                         'Authorization' => 'Bearer '. Settings::get('facebook_access_token'),
                         'Content-Type' => 'application/json',
                     ],
                     'json' => [
                         'messaging_product' => 'whatsapp',
                         'to' => $clientPhone,
                         'type' => 'template',
                         'template' => [
                             'name' => 'boo',
                             'language' => ['code' => 'ar'],
                             'components' => [
                                   [
                                          'type' => 'header',
                                          'parameters' => [
                                              [
                                                 'type' => 'image',
                                                 'image' => ['link' => $branchImageUrl],
                                              ],
                                          ],
                                   ],
                                   [
                                          'type' => 'body',
                                          'parameters' => $templateVars, // Add the template variables here
                                   ],
                             ],
                         ],
                     ],
              ]);
              logger('response' , [$response->getBody()]);
       }

       public function sendAppointmentFinished($clientPhone,$clientName,$branchImageUrl,$branchLocation,$branchWorkDesc,$locationUrl)
       {
              if(!Settings::get('facebook_access_token')){
                     $this->refreshToken();
              }
              $clientPhone = ltrim((new PhoneNumber($clientPhone, 'SA'))->formatE164(), '+');
              $client = new Client();

              $templateVars = [
                     ['type' => 'text', 'text' => $clientName],
                     ['type' => 'text', 'text' => $branchLocation],
                     ['type' => 'text', 'text' => $branchWorkDesc],
                     ['type' => 'text', 'text' => $locationUrl]
              ];

              $response = $client->post('https://graph.facebook.com/v20.0/'.env("WHATSAPP_FROM_PHONE_NUMBER_ID").'/messages', [
                     'headers' => [
                         'Authorization' => 'Bearer '. Settings::get('facebook_access_token'),
                         'Content-Type' => 'application/json',
                     ],
                     'json' => [
                         'messaging_product' => 'whatsapp',
                         'to' => $clientPhone,
                         'type' => 'template',
                         'template' => [
                             'name' => 'car_ready',
                             'language' => ['code' => 'ar'],
                             'components' => [
                                   [
                                          'type' => 'header',
                                          'parameters' => [
                                              [
                                                 'type' => 'image',
                                                 'image' => ['link' => $branchImageUrl],
                                              ],
                                          ],
                                   ],
                                   [
                                          'type' => 'body',
                                          'parameters' => $templateVars, // Add the template variables here
                                   ],
                             ],
                         ],
                     ],
              ]);
              logger('response' , [$response->getBody()]);
       }
}
