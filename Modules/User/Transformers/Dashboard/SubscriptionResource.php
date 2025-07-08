<?php

namespace Modules\User\Transformers\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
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
            'status' => $this->status,
            'likes_count' => $this->likes_count,
            'max_likes_number' => $this->max_likes_number,
            'is_unlimited' => $this->is_unlimited,
            'expire_at' => $this->expire_at,
            'billing_data' => $this->billing_data,
            'client' => $this->client,
            'package' => $this->package,
            'created_at' => date('d-m-Y', strtotime($this->created_at)),
        ];
    }
}
