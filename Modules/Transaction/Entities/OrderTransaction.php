<?php

namespace Modules\Transaction\Entities;

use Modules\Ecommerce\Entities\Order;
use Modules\Transaction\Transformers\Api\TransactionResource;
use Modules\Ecommerce\Traits\CartTrait;

class OrderTransaction extends TransactionInterface
{
  use CartTrait;
    
  static function createTransaction($request,$model): TransactionResource{

    $transaction = Transaction::updateOrCreate([
      'status' => Transaction::PENDING,
      'client_id' => $request->user('student')->id,
      'transaction_type' => Order::class,
    ],[
      'method' => Transaction::PAYMENT_METHOD,
      'status' => Transaction::PENDING,
      'client_id' => $request->user('student')->id,
      'transaction_type' => Order::class,
      'transaction_id' => $model->id,
      'payment_id' => null,
      'tran_id' => null,
      'amount' => $model->total_price,
    ]);
    
    return new TransactionResource($transaction);
  }

  public function updateSuccessModel($model, $user, $transaction): Transaction{

    $model->status = 'pending';
    $model->save();
    $this->getCart($user->id)->clear();

    return $transaction;
  }
  public function updateFailedModel($model, $user, $transaction): Transaction{

    return $transaction;
  }
}
