<?php

namespace Modules\Transaction\Entities;

use Illuminate\Http\Request;
use Modules\Area\Entities\Country;
use Modules\Authentication\Foundation\MobileAuthentication;
use Modules\Transaction\Services\HyperPayPaymentService;
use Modules\Transaction\Transformers\Api\TransactionResource;

abstract class TransactionInterface
{
  use MobileAuthentication;

  abstract static function createTransaction($request, $model): TransactionResource;
  abstract public function updateSuccessModel($model, $user, $transaction): Transaction;
  abstract public function updateFailedModel($model, $user, $transaction): Transaction;

  public function updatingCheckoutTransaction(Request $request, $transaction){

    return $request;
  }

  public function getHyperPayData(Request $request, $transaction){

    $user = $transaction->user;

    return [
      'givenName' => $user->name ?? '',
      'surname' => $user->name ?? '',
      'email' => $user->email ?? '',
      'country' => $transaction->country,
      'street1' => $transaction->street1 ,
      'city' => $transaction->city,
      'state' => $transaction->state,
      'postcode' => $transaction->zip_postal_code,
      'address' => $transaction->address,
      'phone_code' => $transaction->phone_code ,
      'phone' => $transaction->phone ,
    ];
  }

  public function getTransactionData(Request $request)
  {
    $transaction = Transaction::findOrFail($request['OrderID']);
    $user = $transaction->user;
    $model = $transaction->transaction;

    return [$transaction,$user,$model];
  }

  public function checkout($request){

    $transaction = Transaction::where('status', Transaction::PENDING)->findOrFail($request->transaction_id);
    $transaction->tran_id = config('hyperPay.active_payments')[$request->payment_method]['key'];
    $transaction->save();
    $transaction->refresh();

    $country = Country::find($request->country);
    $city = $request->city_id ? $country->cities()->find($request->country)->getTranslation('title','en') : $request->city_name;

    $request = $this->updatingCheckoutTransaction($request, $transaction);
    $transaction->update([
      'country' => optional($country)->iso2 ?? 'SA',
      'street1' => $request->street1 ,
      'city' => $city,
      'state' => $request->state,
      'postcode' => $request->zip_postal_code,
      'address' => $request->address,
      'phone_code' => $request->phone_code ,
      'phone' => $request->phone ,
    ]);

    $transaction->refresh();

    $redirect = (new HyperPayPaymentService)->send($transaction, $transaction->type,'transaction',$this->getHyperPayData($request, $transaction));
  
    if (isset($redirect['status'])) {

        if ($redirect['status'] == true) {
            return $redirect['transaction'];
        } 
    }

    return false;
  }

  public function success(Request $request)
  {
    [$transaction,$user,$model] = $this->getTransactionData($request);

    $transaction->update([
        'status' => Transaction::PAID,
        'result' => isset($request['Result']) ? $request['Result'] : null,
        'auth' => isset($request['Auth']) ? $request['Auth'] : null,
        'tran_id' => isset($request['TranID']) ? $request['TranID'] : null,
        'track_id' => isset($request['TrackID']) ? $request['TrackID'] : null,
        'payment_id' => isset($request['PaymentID']) ? $request['PaymentID'] : null,
        'post_date' => isset($request['PostDate']) ? $request['PostDate'] : null,
        'ref' => isset($request['Ref']) ? $request['Ref'] : null,
    ]);

    return $this->updateSuccessModel($model, $user, $transaction);
  }

  public function failed(Request $request)
  {
    
    [$transaction,$user,$model] = $this->getTransactionData($request);

    $transaction->update([
        'status' => Transaction::FAILED,
        'result' => isset($request['Result']) ? $request['Result'] : null,
        'auth' => isset($request['Auth']) ? $request['Auth'] : null,
        'tran_id' => isset($request['TranID']) ? $request['TranID'] : null,
        'track_id' => isset($request['TrackID']) ? $request['TrackID'] : null,
        'payment_id' => isset($request['PaymentID']) ? $request['PaymentID'] : null,
        'post_date' => isset($request['PostDate']) ? $request['PostDate'] : null,
        'ref' => isset($request['Ref']) ? $request['Ref'] : null,
    ]);

    return $this->updateSuccessModel($model, $user, $transaction);
  }

  public function redirectToSuccess($transaction){

    return redirect(route("frontend.payment.invoice","{$transaction->id}-{$transaction->transaction_id}-{$transaction->client_id}"));
  }

  public function redirectToFailed($transaction){

    return redirect(route('frontend.invoice.show',$transaction->id));
  }
}
