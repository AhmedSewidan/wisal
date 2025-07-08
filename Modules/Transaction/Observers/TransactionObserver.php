<?php
  
namespace Modules\Transaction\Observers;
  
use Modules\Transaction\Entities\Transaction;
use Illuminate\Support\Str;
  
class TransactionObserver
{
  
   
    /**
     * Handle the Client "created" event.
     *
     * @param  \Modules\Transaction\Entities\Transaction  $transaction
     * @return void
     */
    public function creating(Transaction $transaction)
    {
        if (empty($model->uuid)) {
            $transaction->uuid = (string) Str::uuid();
        }
    }
   
}