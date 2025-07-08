<?php

namespace Modules\Transaction\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
           'id' => $this->uuid,
           'amount' => $this->amount,
           'tax' => $this->tax,
           'status' => $this->status,
           'tax_percentage' => $this->tax_percentage,
           'created_at'    => date('d-m-Y' , strtotime($this->created_at)),
       ];
    }
}
