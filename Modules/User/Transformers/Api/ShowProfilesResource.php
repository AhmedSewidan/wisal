<?php

namespace Modules\User\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Area\Transformers\Api\CountryResource;
use Modules\Area\Transformers\Api\StateResource;
use Modules\Category\Transformers\Api\CategoryValueResource;

class ShowProfilesResource extends JsonResource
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
            'id'              => $this->client?->id,
            'profile_id'      => $this->id,
            'name'            => $this->client?->name,
            'age'             => $this->age,
            'gender'             => $this->gender,
            'length'          => $this->length,
            'bio'             => $this->bio,
            'state'           => new StateResource( $this->state),
            'country'         => new CountryResource( $this->country),
            'photo'           => $this->client?->getFirstMedia('images')?->getUrl() ?? null,
            'category_values' => CategoryValueResource::collection($this->client?->categoryValues),
            'private_photos'  => $this->gender === 'male' 
                ? PhotoResource::collection($this->client?->getMedia('private_photos')) : null,
        ];
    }
}
