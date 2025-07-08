<?php

namespace Modules\User\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'phone_code'    => $this->phone_code,
            'is_verified'   => $this->is_verified,
            'status'        => $this->status,
            'created_at'    => date('d-m-Y', strtotime($this->created_at)),
            "without_subscription" => $this->profile?->without_subscription ??  false,
            // 'subscription'  => new SubscriptionResource($this->subscription),
        ];
    }
}
