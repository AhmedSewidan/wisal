<?php

namespace Modules\Transaction\Entities;

use Modules\Courses\Entities\CourseClass;
use Modules\Transaction\Transformers\Api\TransactionResource;

class CourseClassTransaction extends TransactionInterface
{
    
  static function createTransaction($request,$model): TransactionResource{

    $transaction = Transaction::updateOrCreate([
      'status' => Transaction::PENDING,
      'client_id' => $request->user()->id,
      'transaction_type' => CourseClass::class,
    ],[
      'method' => Transaction::PAYMENT_METHOD,
      'status' => Transaction::PENDING,
      'client_id' => $request->user()->id,
      'transaction_type' => CourseClass::class,
      'transaction_id' => $model->id,
      'payment_id' => null,
      'tran_id' => null,
      'amount' => $model->course?->price,
    ]);
    
    return new TransactionResource($transaction);
  }


  public function updateSuccessModel($model, $user, $transaction): Transaction{

    $user->requests()->create([
        'price' => $model->course?->price,
        'course_id' => $model->id,
        'status' => CourseClass::ACCEPTED_STATUS,
    ]);
    
    return $transaction;
  }
  public function updateFailedModel($model, $user, $transaction): Transaction{

    return $transaction;
  }
}
