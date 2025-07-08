<?php

namespace Modules\Catalog\Repositories\Api;

use Carbon\Carbon;
use Modules\Catalog\Entities\ClientRequest;
use Modules\Catalog\Entities\ClientRequestPayment;
use Modules\Transaction\Entities\Transaction;
use Modules\User\Entities\Client;
use Modules\User\Entities\Subscription;
use Modules\User\Transformers\Api\SubscriptionResource;

class ClientRequestPaymentRepository
{

    function __construct(protected ClientRequest $clientRequest, protected ClientRequestPayment $requestPayment)
    {
    }

    public function submitMeetingPayment(Client $client, ClientRequest $clientRequest, $payment = null)
    {
        try {

            $typeOfClientAuth = match (true) {
                $clientRequest->sender_id === $client->id => 'sender',
                $clientRequest->receiver_id === $client->id => 'receiver',
                default => null
            };

            if (!$typeOfClientAuth) {
                throw new \Exception(__('Unauthorized to do this action'));
            }

            $isPaid = $clientRequest
                ->payments()
                ->where('type', $typeOfClientAuth)
                ->where('status', 'success')
                ->exists();

            if ($isPaid) {
                throw new \Exception(__('This request has been paid in advance'));
            }

            $amount = $payment == Transaction::VODA_INSTA ? $clientRequest->amountWithEG()
                : $clientRequest->countryAmount($client->profile->is_egyptian);

            $payment = $clientRequest->payments()->create([
                'client_request_id' => $clientRequest->id,
                'amount' => $amount,
                'type' => $typeOfClientAuth,
                'status' => 'pending',
            ]);
            
            return $payment;
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}
