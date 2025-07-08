<?php

namespace Modules\Transaction\Repositories\Api;

use Modules\Transaction\Entities\Transaction;

class TransactionRepository
{
    protected $transaction;

    function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function createVodaInstaTransaction($model, $price, $invoicePhoto = null)
    {
        $transaction = $this->transaction->create([
            "amount" => $price,
            "method" => Transaction::VODA_INSTA,
            "status" => Transaction::PENDING,
            "transaction_type" => get_class($model),
            "transaction_id" => $model->id,
        ]);

        if ($invoicePhoto) {
            $transaction->addMedia($invoicePhoto)->toMediaCollection('invoice_photos');
        }

        return $transaction;
    }
}
