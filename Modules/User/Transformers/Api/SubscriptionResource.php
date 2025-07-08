<?php

namespace Modules\User\Transformers\Api;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Catalog\Transformers\Api\PackageResource;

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
            'package' => new PackageResource($this->package),
            'status' => $this->status,
            'expire_at' => Carbon::parse($this->expire_at)->toDateString(),
            'likes_count' => $this->likes_count,
            'max_likes_number' => $this->max_likes_number,
            'is_unlimited' => $this->is_unlimited,
        ];
    }
}
