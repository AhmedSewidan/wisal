<?php

namespace Modules\Transaction\Entities;

use Modules\Event\Entities\EventReservation;
use Modules\Transaction\Transformers\Api\TransactionResource;
use Illuminate\Http\Request;

class EventReservationsTransaction extends TransactionInterface
{
    
  static function createTransaction($request,$model): TransactionResource{

    if($request->user('student')){
      $transaction = Transaction::updateOrCreate([
        'status' => Transaction::PENDING,
        'client_id' => $request->user('student')->id,
        'transaction_type' => EventReservation::class,
      ],[
        'method' => Transaction::PAYMENT_METHOD,
        'status' => Transaction::PENDING,
        'client_id' => $request->user('student')->id,
        'transaction_type' => EventReservation::class,
        'transaction_id' => $model->id,
        'payment_id' => null,
        'tran_id' => null,
        'amount' => $model->price,
      ]);
    }else{
      $transaction = Transaction::create([
        'method' => Transaction::PAYMENT_METHOD,
        'status' => Transaction::PENDING,
        'client_id' => null,
        'transaction_type' => EventReservation::class,
        'transaction_id' => $model->id,
        'payment_id' => null,
        'tran_id' => null,
        'amount' => $model->price,
      ]);
    }
    
    
    return new TransactionResource($transaction);
  }

  public function updateSuccessModel($model, $user, $transaction): Transaction{

    $model->status = EventReservation::ACCEPTED_STATUS;
    $model->save();
    
    return $transaction;
  }
  public function updateFailedModel($model, $user, $transaction): Transaction{

    $model->delete();
    return $transaction;
  }

  public function updatingCheckoutTransaction(Request $request, $transaction){

    $model = $transaction->transaction;
    
    $request->merge([
      'name' => $model->name,
      'email' => $model->email,
      'phone_code' => $model->phone_code,
      'phone' => $model->phone,
    ]);

    return $request;
  }
}
