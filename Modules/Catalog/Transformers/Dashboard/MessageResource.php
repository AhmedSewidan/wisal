<?php

namespace Modules\Catalog\Transformers\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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
            'message' => $this->id,
            'client_id' => $this->client?->name,
            'message_status' => $this->message_status ? 'published' : 'in_review',
            'created_at' => date('d-m-Y', strtotime($this->created_at)),
        ];
    }
}
