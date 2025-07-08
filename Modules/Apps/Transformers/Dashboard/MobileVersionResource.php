<?php

namespace Modules\Apps\Transformers\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Apps\Entities\AppHome;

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
            'last_version' => $this->last_version,
            'force_update' => $this->force_update,
            'deleted_at' => $this->deleted_at,
            'created_at' => date('d-m-Y', strtotime($this->created_at)),
        ];
    }
}
