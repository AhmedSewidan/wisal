<?php

namespace Modules\Catalog\Transformers\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Catalog\Enums\ClientRequestStatus;

class ClientRequestResource extends JsonResource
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
            'sender' => $this->sender,
            'receiver' => $this->receiver,
            'user' => $this->user,
            'status' => ClientRequestStatus::label($this->status),
            'meeting_url' => $this->meeting_url,
            'meeting_date' => date('d-m-Y', strtotime($this->meeting_date)),
            'created_at' => date('d-m-Y', strtotime($this->created_at)),
        ];
    }
}
