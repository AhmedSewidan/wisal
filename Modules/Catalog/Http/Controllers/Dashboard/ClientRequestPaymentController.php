<?php

namespace Modules\Catalog\Http\Controllers\Dashboard;

use App;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Core\Traits\Dashboard\CrudDashboardController;
use Modules\Transaction\Repositories\Dashboard\TransactionRepository;

class ClientRequestPaymentController extends Controller
{
    use CrudDashboardController;

    public function acceptPayment($paymentId, $transactionId, TransactionRepository $transactionRepo)
    {
        try {
            DB::beginTransaction();

            $payment = $this->repository->successPayment($paymentId);
            $transaction = $transactionRepo->acceptVodaInstaTransaction($transactionId);
    
            if (!$payment || !$transaction) {
                return $this->responseJson([false  , __('Failed to accept transaction')]);
            }
            DB::commit();

            return $this->responseJson([true  , __('Transaction accepted successfully')]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseJson([false  , __('apps::dashboard.messages.failed')]);
        }
    }

    public function rejectPayment($paymentId, $transactionId, TransactionRepository $transactionRepo)
    {
        try {
            DB::beginTransaction();

            $payment = $this->repository->failedPayment($paymentId);
            $transaction = $transactionRepo->rejectVodaInstaTransaction($transactionId);
    
            if (!$payment || !$transaction) {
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
