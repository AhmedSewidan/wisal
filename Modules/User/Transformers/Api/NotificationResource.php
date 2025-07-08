<?php

namespace Modules\User\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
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
            'title' => $this->title,
            'body' => $this->body,
            'created_at' => $this->created_at 
                    ? \Carbon\Carbon::parse($this->created_at)
                        ->locale(locale())
                        ->isoFormat('DD MMMM YYYY - hh:mm A')
                    : null,
        ];
    }
}
