<?php

namespace Modules\Transaction\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CheckoutTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
           'id' => $this->id,
           'response_url' => route("frontend.payment.response"),
           'hyperPay_view_url' => ((config('hyperPay.mode') == 'live') ? config('hyperPay.view_live_url') : config('hyperPay.view_test_url'))
            . $this->payment_id,
           'tran_id'            => $this->tran_id,
           'amount'            => $this->amount,
           'created_at'    => date('d-m-Y' , strtotime($this->created_at)),
       ];
    }
}
