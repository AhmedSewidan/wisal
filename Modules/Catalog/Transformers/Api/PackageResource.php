<?php

namespace Modules\Catalog\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $clientIsEgyptian = request()->user()?->profile?->is_egyptian ?? false;
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->countryPrice($clientIsEgyptian),
            'price_egp' => $this->price_egp,
            'likes_number' => $this->likes_number,
            'unlimited_status' => $this->unlimited_status,
            'period_in_days' => $this->period_in_days,
        ];
    }
}
