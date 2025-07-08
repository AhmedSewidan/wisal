<?php

namespace Modules\User\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Area\Transformers\Api\CountryResource;
use Modules\Area\Transformers\Api\StateResource;
use Modules\Category\Transformers\Api\CategoryValueResource;

class ClientProfileResource extends JsonResource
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
            'id'              => $this->id,
            // 'profile_id'      => $this->profile?->id,
            'name'            => $this->name,
            'email'           => $this->email,
            'phone'           => $this->phone,
            'phone_code'      => $this->phone_code,
            'is_verified'     => $this->is_verified,
            'status'          => $this->status,
            'age'             => $this->profile?->age,
            'length'          => $this->profile?->length,
            'is_egyptian'     => $this->profile?->is_egyptian,
            'bio'             => $this->profile?->bio,
            'national_id'     => $this->profile?->national_id,
            'gender'          => $this->profile?->gender,
            'job'             => $this->profile?->job,
            'likes_count'     => $this->profile?->likes_count,
            'image_status'    => $this->profile?->image_status,
            "without_subscription" => $this->profile?->without_subscription ??  false,
            'photo'           => $this->getFirstMedia('images')?->getUrl() ?? null,
            'private_photos'  => PhotoResource::collection($this->getMedia('private_photos')),
            'state'           => new StateResource($this->profile?->state),
            'country'         => new CountryResource($this->profile?->country),
            'category_values' => CategoryValueResource::collection($this->categoryValues),
            'created_at'      => date('d-m-Y', strtotime($this->created_at)),
        ];
    }
}
