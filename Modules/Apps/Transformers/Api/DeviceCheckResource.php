<?php

namespace Modules\Apps\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class DeviceCheckResource extends JsonResource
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
            'key' => $this->key,
            'operator' => $this->operator,
            'value' => $this->value,
        ];
    }
}
