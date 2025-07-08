<?php

namespace Modules\Catalog\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Transformers\Api\PhotoResource;
use Carbon\Carbon;

class MessageResource extends JsonResource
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
            'id'             => $this->id,
            'message'        => $this->message,
            'message_status' => $this->message_status,
            'reply'          => $this->reply,
            'photos'  => PhotoResource::collection($this->getMedia('messages_photos')),
            'reply_photos'  => PhotoResource::collection($this->getMedia('reply_photos')),
            'created_at' => $this->created_at 
                    ? Carbon::parse($this->created_at)->locale(locale())->diffForHumans()
                    : null,
        ];
    }
}
