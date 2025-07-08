<?php

namespace Modules\User\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Core\Traits\Dashboard\CrudDashboardController;
use Modules\Transaction\Repositories\Dashboard\TransactionRepository;

class SubscriptionController extends Controller
{
    use CrudDashboardController;
    
    public function packadgesDatatable(Request $request)
    {
        return $this->repository->packagesQueryTable($request)->get();
    }

    public function cancelSubscription($id)
    {
        try {
            $subscription = $this->repository->cancelSubscription($id);

            if(!$subscription){
                return $this->updateError(null , [false  , __('apps::dashboard.messages.failed')]);
            }

            return $this->updatedResponse(null , [true , __('Subscription canceled successfully')]);
        } catch (\Throwable $th) {
            return $this->updateError(null , [false  , __('apps::dashboard.messages.failed')]);
        }
    }

    public function acceptSubscription($subscriptionId, $transactionId, TransactionRepository $transactionRepo)
    {
        try {
            DB::beginTransaction();

            $subscription = $this->repository->activeSubscription($subscriptionId);
            $transaction = $transactionRepo->acceptVodaInstaTransaction($transactionId);
    
            if (!$subscription || !$transaction) {
                return $this->responseJson([false  , __('Failed to accept transaction')]);
            }
            DB::commit();

            return $this->responseJson([true  , __('Transaction accepted successfully')]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseJson([false  , __('apps::dashboard.messages.failed')]);
        }
    }

    public function rejectSubscription($subscriptionId, $transactionId, TransactionRepository $transactionRepo)
    {
        try {
            DB::beginTransaction();

            $subscription = $this->repository->cancelSubscription($subscriptionId);
            $transaction = $transactionRepo->rejectVodaInstaTransaction($transactionId);
    
            if (!$subscription || !$transaction) {
                return $this->responseJson([false  , __('Failed to accept transaction')]);
            }
            DB::commit();

            return $this->responseJson([true  , __('Transaction rejeted successfully')]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseJson([false  , __('apps::dashboard.messages.failed')]);
        }
    }

}
