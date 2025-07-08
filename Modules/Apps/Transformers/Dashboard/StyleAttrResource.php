<?php

namespace Modules\Apps\Transformers\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;

class StyleAttrResource extends JsonResource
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
            'type' => $this->type,
            'var_name' => $this->var_name,
            'label' => $this->label,
            'created_at' => date('d-m-Y', strtotime($this->created_at)),
        ];
    }
}
