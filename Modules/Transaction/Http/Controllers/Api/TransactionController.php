<?php

namespace Modules\Transaction\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Transaction\Entities\Transaction;

use Modules\Transaction\Transformers\Api\TransactionResource;

class TransactionController extends ApiController
{
    public function show($transactionId)
    {
        try {
            $transaction = Transaction::where('uuid' , $transactionId)->first();

            if(!$transaction){
                return $this->error(__('Transaction doeasn\'t exists'));
            }

            return $this->response(new TransactionResource($transaction));
        } catch (\Throwable $th) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }
}
