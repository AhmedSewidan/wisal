<?php

namespace Modules\User\Transformers\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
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
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'phone_code'    => $this->phone_code,
            'phone'         => $this->phone,
            'block_status'  => $this->block_status,
            'created_at'    => \Carbon\Carbon::parse($this->created_at)
                ->locale(locale())
                ->isoFormat('DD MMMM YYYY'),
        ];
    }
}
