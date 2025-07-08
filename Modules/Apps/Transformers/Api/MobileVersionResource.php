<?php

namespace Modules\Apps\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Courses\Transformers\Api\CourseResource;

class MobileVersionResource extends JsonResource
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
            'id' => $this->id,
            'system' => $this->system,
            'version' => $this->version,
            'production_status' => $this->production_status,
            'force_update' => $this->force_update,
            'last_version' => $this->last_version
        ];
    }
}
