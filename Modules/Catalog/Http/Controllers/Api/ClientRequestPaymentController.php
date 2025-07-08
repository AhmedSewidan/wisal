<?php

namespace Modules\Catalog\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Entities\ClientRequest;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Catalog\Http\Requests\Api\ClientRequestPaymentRequest;
use Modules\Catalog\Http\Requests\Api\MeetingTransactionRequest;
use Modules\Catalog\Repositories\Api\ClientRequestPaymentRepository;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Repositories\Api\TransactionRepository;
use Modules\Transaction\Services\StripePaymentService;
use Modules\User\Http\Requests\Api\SubscriptionRequest;

class ClientRequestPaymentController extends ApiController
{
    use StripePaymentService {
        __construct as stripeConstruct;
    }

    public function __construct(protected ClientRequestPaymentRepository $repository)
    {
        $this->stripeConstruct();
    }

    public function createPaymentMeetingUrl($requestId)
    {
        try {
            $client = request()->user();

            $clientRequest = ClientRequest::find($requestId);

            if (!$clientRequest) {
                return $this->error(__('The request does not exist'));
            }

            if (!$clientRequest->checkClientInRequest()) {
                return $this->error(__('Unauthorized to do this action'));
            }

            $requestPaymnet = $this->repository->submitMeetingPayment($client, $clientRequest);

            if (!$requestPaymnet) {
                return $this->error(__('apps::dashboard.messages.failed'));
            }

            return $this->response(
                [
                    'payment_url' => $this->send(
                        $requestPaymnet->amount,
                        $requestPaymnet,
                        "api.requests.pay.meeting.success",
                        "api.requests.pay.meeting.failed"
                    )
                ],
                __('The payment url was created successfully')
            );
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        } catch (\Throwable $th) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function createPendingMeetingTransaction(MeetingTransactionRequest $request, TransactionRepository $transactionRepo)
    {
        DB::beginTransaction();
        try {
            $client = request()->user();

            $clientRequest = ClientRequest::find($request->client_request_id);

            if (!$clientRequest) {
                return $this->error(__('The request does not exist'));
            }

            $pendingMeetingTransaction = $this->repository->submitMeetingPayment($client, $clientRequest, Transaction::VODA_INSTA);
            $pendingTransaction = $transactionRepo->createVodaInstaTransaction($pendingMeetingTransaction, $pendingMeetingTransaction->amount, $request->invoice_photo);
    
            if (!$pendingMeetingTransaction || !$pendingTransaction) {
                return $this->error(__('Failed to create subscription or create transaction') );
            }
            DB::commit();
            return $this->response([], __('Data has been sent to the admin successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage());
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function payMeetingSuccess(Request $request, $transactionId)
    {
        return $this->checkoutSuccess($request, $transactionId);
    }

    public function payMeetingFailed(Request $request, $transactionId)
    {
        return $this->failed($transactionId);
    }

    protected function paymentSuccess($requestPaymnet, $transaction)
    {
        $requestPaymnet->status = 'success';
        $requestPaymnet->save();

        $typeOfOtherClient = $requestPaymnet->type === 'sender' ? 'receiver' : 'sender';
        $clientRequest = $requestPaymnet->request;

        $idOtherClientPaid = $clientRequest->payments()
            ->where('type', $typeOfOtherClient)
            ->where('status', 'success')
            ->exists();

        if ($idOtherClientPaid) {
            $clientRequest->status = ClientRequestStatus::REQUEST_PAID->value;
            $clientRequest->save();
        }

        return redirect()->away("{$transaction->track_id}/payment-response/$transaction->uuid?status=success&id=$transaction->uuid");
    }

    protected function paymentFailed($requestPaymnet, $transaction)
    {
        $requestPaymnet->delete();
        return redirect()->away("{$transaction->track_id}/payment-response/$transaction->uuid?status=failed&id=$transaction->uuid");
    }
}
