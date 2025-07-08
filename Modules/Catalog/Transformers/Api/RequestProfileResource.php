<?php

namespace Modules\Catalog\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Area\Transformers\Api\CountryResource;
use Modules\Area\Transformers\Api\StateResource;
use Modules\Category\Transformers\Api\CategoryValueResource;
use Modules\User\Transformers\Api\PhotoResource;

class RequestProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $profile = $this->profile;
        $client = $profile?->client;
        $accessPrivatePhotos = $profile->gender === 'female' ? 
            $this->request->access_private_photos : true;

        return [
            'id'             => $profile?->client_id,
            'profile_id'     => $profile?->id,
            'name'           => $client?->name,
            'age'            => $profile?->age,
            'gender'            => $profile?->gender,
            'length'         => $profile?->length,
            'bio'            => $profile?->bio,
            'state'          => new StateResource($profile?->state),
            'country'        => new CountryResource($profile?->country),
            'request'        => [
                'id'                => $this->request->id,
                'alert'             => $this->request->alert,
                'amount'             => $this->request->country_amount,
                'current_status'    => $this->request->current_status,
                'upcoming_status'   => $this->request->upcoming_status,
                'feedback_status'   => $this->request->feedback_status,
                'meeting_url'       => $this->request->meeting_url,
                'meeting_date' => $this->request->meeting_date
                    ? \Carbon\Carbon::parse($this->request->meeting_date)
                    ->locale(locale())
                    ->isoFormat('DD MMMM YYYY - hh:mm A')
                    : null,
            ],
            'private_photos'  =>  $accessPrivatePhotos
                ? PhotoResource::collection($client->getMedia('private_photos'))
                : [],
            'phone'            => $this->request->access_phone ? $client?->phone : null,
            'photo'            => $client?->getFirstMedia('images')?->getUrl() ?? null,
            'category_values'  => CategoryValueResource::collection($client?->categoryValues),
        ];
    }
}
