<?php

namespace Modules\Transaction\Http\Controllers\Frontend;

use maree\hyperPay\HyperPay;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Courses\Entities\Course;
use Modules\Courses\Entities\CourseClass;
use Modules\Courses\Http\Controllers\Api\CourseController;
use Modules\Event\Entities\EventReservation;
use Modules\Event\Http\Controllers\Api\EventController;
use Modules\Transaction\Entities\Transaction;

use File;

class TransactionController extends Controller
{
    public function checkout($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('transaction::frontend.payment.checkout', compact('transaction'));
    }
    public function paymentResponse(Request $request)
    {
        $transaction = Transaction::where('payment_id', $request->id)->firstOrFail();
        $transaction->update([
            'status' =>  Transaction::PAID
        ]);
        $response = HyperPay::checkoutResponseStatus($request->resourcePath,$transaction->tran_id);  

        if($transaction->transaction instanceof CourseClass){
            
            return (new CourseController)->hyperPayCallback($request,$response,$transaction);

        }elseif($transaction->transaction instanceof EventReservation){

            return (new EventController)->hyperPayCallback($request,$response,$transaction);
        }
        
        abort(404);
    }



    public function invoiceView(Request $request,$id)
    {
        //$decrypt has 3 elements output
        //emelent 0 => model ID
        //emelent 1 => transaction ID
        //emelent 2 => client ID
        $decrypt = explode("-",$id);
        
        $transaction = Transaction::with(['transaction','user'])->where([
            'client_id' => (isset($decrypt[2]) ? $decrypt[2] : null), 
            'transaction_id' => (isset($decrypt[1]) ? $decrypt[1] : null), 
            'status' => Transaction::PAID, 
            
        ])
        ->findOrFail((isset($decrypt[0]) ? $decrypt[0] : null));

        $photo_url = asset("uploads/export-invoices/{$id}/invoice.png");

        return view('transaction::frontend.payment.invoice',compact('transaction','photo_url'));
    }

    public function sendmailAndDeleteSh(Request $request,$id)
    {
        $transaction = Transaction::with(['transaction','user'])->findOrFail($id);

        $id = "{$transaction->id}-{$transaction->transaction_id}-{$transaction->client_id}";
        $path = public_path("uploads/export-invoices/{$id}");

        // if(optional($transaction->user)->email){

        //     Mail::to($transaction->user->email)->send(new TransactionInvoiceNotification(
        //         (route('frontend.payment.invoice', $id)."?with_download=1"),
        //     $id));
        // }


        File::delete("$path/run.sh");

        return response()->json([]);
    }


}
