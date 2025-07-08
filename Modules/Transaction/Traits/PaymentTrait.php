<?php

namespace Modules\Transaction\Traits;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Transaction\Services\StripePaymentService;

trait PaymentTrait
{
    static function getPaymentGateway($payment)
    {
        // return new StripePaymentService();
    }

    static function buildTapRequestData($data ,Request $request){

        $request->merge([
           'OrderID' => isset($data['metadata']['udf5']) ? $data['metadata']['udf5'] : null,
           'userToken' => isset($data['metadata']['udf6']) ? $data['metadata']['udf6'] : null,
           'Result' => isset($data['status']) ? $data['status'] : null,
           'Auth' => isset($data['transaction']['authorization_id']) ? $data['transaction']['authorization_id'] : null,
           'TranID' => isset($data['id']) ? $data['id'] : null,
           'PostDate' => isset($data['transaction']['created']) ? $data['transaction']['created'] : null,
           'Ref' => null,
           'TrackID' => isset($data['reference']['track']) ? $data['reference']['track'] : null,
           'PaymentID' => isset($data['reference']['payment']) ? $data['reference']['payment'] : null,
        ]);

        return $request;
    }

    static function buildUpaymentRequestData($data ,Request $request){

        $request->merge([
            'userToken' => $request->cust_ref ?? null,
        ]);

        return $request;
    }

    static function buildMyFatoorahRequestData($data ,Request $request){

        $data = (array)$data;
        $request->merge([
           'OrderID' => isset($data['CustomerReference']) ? $data['CustomerReference'] : null,
           'userToken' => isset($data['UserDefinedField']) ? $data['UserDefinedField'] : null,
        //    'Result' => 'CAPTURED',
           'Result' => isset($data['InvoiceStatus']) && $data['InvoiceStatus'] == 'Paid' ? 'CAPTURED' : null
        ]);
        
        if(isset($data['InvoiceTransactions']) && isset($data['InvoiceTransactions'][0])){
            $InvoiceTransactions = $data['InvoiceTransactions'][0];
            $request->merge([
                'Auth' => $InvoiceTransactions->AuthorizationId ?? null,
                'TranID' => $InvoiceTransactions->TransactionId ?? null,
                'PostDate' => $InvoiceTransactions->TransactionDate ? 
                    Carbon::parse($InvoiceTransactions->TransactionDate)->toDateTimeString() : null,
                'Ref' => $InvoiceTransactions->ReferenceId ?? null,
                'TrackID' => $InvoiceTransactions->TrackId ?? null,
                'PaymentID' => $InvoiceTransactions->PaymentId ?? null,
             ]);
        }
        
        return $request;
    }

    static function buildHyperPayRequestData($data ,Request $request,$localTransaction){

        $request->merge([
           'OrderID' => $localTransaction->id,
           'userToken' => null,
           'Result' => isset($data['key']) && $data['key'] == 'success' ? 'CAPTURED' : null
        ]);
        
        if(isset($data['responseData'])){
            $InvoiceTransactions = $data['responseData'];
            $request->merge([
                'Auth' =>  null,
                'TranID' => isset($InvoiceTransactions['paymentBrand']) ? $InvoiceTransactions['paymentBrand'] : null,
                'PostDate' => $InvoiceTransactions['timestamp'] ? 
                    Carbon::parse($InvoiceTransactions['timestamp'])->toDateTimeString() : null,
                'Ref' => isset($InvoiceTransactions['id']) ? $InvoiceTransactions['id'] : null,
                'TrackID' =>  null,
                'PaymentID' => isset($data['checkoutId']) ? $data['checkoutId'] : null,
             ]);
        }
        
        return $request;
    }
}
