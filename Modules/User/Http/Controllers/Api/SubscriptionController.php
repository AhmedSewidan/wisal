<?php

namespace Modules\User\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Transaction\Entities\Transaction;
use Modules\Transaction\Repositories\Api\TransactionRepository;
use Modules\Transaction\Services\StripePaymentService;
use Modules\User\Http\Requests\Api\SubscriptionTransactionRequest;
use Modules\User\Http\Requests\Api\SubscriptionRequest;
use Modules\User\Repositories\Api\SubscriptionRepository;
use Modules\User\Transformers\Api\SubscriptionResource;

class SubscriptionController extends ApiController
{
    use StripePaymentService{
        __construct as  stripeConstruct;
    }

    public function __construct(protected SubscriptionRepository $repository)
    {
        $this->stripeConstruct();
    }

    public function getSubscriptions()
    {
        return $this->paginateResponse(
            $this->repository->listSubscriptions(),
            SubscriptionResource::class
        );
    }

    public function getClientSubscription(Request $request)
    {
        $subscription = $request->user()->subscription;
        return $this->response($subscription);
    }

    public function requestSubscription(SubscriptionRequest $request)
    {
        try {
            $client = $request->user();
            $packageId = $request->package_id;
    
            $subscription = $this->repository->requestSubscription($client, $packageId);
    
            if (!$subscription) {
                return $this->error(__('You need to choose a package') );
            }
            
            return $this->response([
                'is_free' => $subscription->status == 'active',
                'payment_url' => $subscription->status == 'active' ? null :$this->send(
                    $subscription->billing_data['price'],
                    $subscription, 
                    "api.subscription.payment.success",
                    "api.subscription.payment.failed")
            ]);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        } catch (\Throwable $th) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function createPendingSubscription(SubscriptionTransactionRequest $request, TransactionRepository $transactionRepo)
    {
        DB::beginTransaction();
        try {
            $client = request()->user();
            $packageId = $request->package_id;
    
            $pendingSubscription = $this->repository->requestSubscription($client, $packageId, Transaction::VODA_INSTA);
            $pendingTransaction = $transactionRepo->createVodaInstaTransaction($pendingSubscription, $pendingSubscription->billing_data['price'], $request->invoice_photo);
    
            if (!$pendingSubscription || !$pendingTransaction) {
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

    public function confirmSubscription($id)
    {
        $subscription = $this->repository->confirmSubscription($id);

        if (!$subscription) {
            return $this->response(false, __('Invalid subscription request'));
        }

        return $this->response($subscription, __('Subscription confirmed successfully'));
    }

    public function subscribeSuccess(Request $request,$transactionId)
    {
        return $this->checkoutSuccess($request,$transactionId);
    }

    public function subscribeFailed(Request $request,$transactionId)
    {
        return $this->failed($transactionId);
    }

    protected function paymentSuccess($subscription,$transaction)
    {
        $subscription->status = 'active';
        $subscription->save();
        return redirect()->away("{$transaction->track_id}/payment-response/$transaction->uuid?status=success&id=$transaction->uuid");
    }

    protected function paymentFailed($subscription,$transaction)
    {
        $subscription->status = 'canceled';
        $subscription->save();
        return redirect()->away("{$transaction->track_id}/payment-response/$transaction->uuid?status=failed&id=$transaction->uuid");
    }
}
