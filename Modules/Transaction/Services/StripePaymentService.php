<?php

namespace Modules\Transaction\Services;

use Illuminate\Http\Request;
use Modules\Transaction\Entities\Transaction;
use Stripe\Stripe;

trait StripePaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }
    
    public function send($price,$model,$successRouteName,$failedRouteName)
    {
        $user = request()->user();

        $transaction = Transaction::create([
            "amount" => $price,
            "transaction_type" => get_class($model),
            "transaction_id" => $model->id,
            "track_id" => request()->call_back_domain ?? env("FRONT_URL"),
        ]);

        $lineItems[] = [
            'price_data' => [
                'currency' => env('CASHIER_CURRENCY'),
                'unit_amount' => $price * 100,
                'product_data' => [
                    'name' => "wesal",
                ],
            ],
            'quantity' => 1,
        ];

        $checkoutSession = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'customer_email' => $user->email,
            'mode' => 'payment',
            'success_url' => route($successRouteName,$transaction->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route($failedRouteName,$transaction->id),
        ]);

        $transaction->payment_id = $checkoutSession->id;
        $transaction->save();

        return $checkoutSession->url;
    }

    public function checkoutSuccess(Request $request,$id)
    {
        $sessionId = $request->query('session_id');
        $checkoutSession = \Stripe\Checkout\Session::retrieve($sessionId);
        $transaction = Transaction::where('status',Transaction::PENDING)->find($id);
        $transaction->result = $checkoutSession;

        if ($checkoutSession->payment_status == 'paid') {

            $transaction->status = Transaction::PAID;
            $transaction->save();
            return $this->paymentSuccess($transaction->transaction,$transaction);
        }else{

            $transaction->status = Transaction::FAILED;
            $transaction->save();
            return $this->paymentFailed($transaction->transaction,$transaction);
        }
    }

    public function failed($id)
    {
        $transaction = Transaction::where('status',Transaction::PENDING)->find($id);
        
        $transaction->status = Transaction::FAILED;
        $transaction->save();
        return $this->paymentFailed($transaction->transaction,$transaction);
    }

    protected function paymentSuccess($model,$transaction)
    {
        return response()->json([]);
    }

    protected function paymentFailed($model,$transaction)
    {
        return response()->json([],400);
    }
}
