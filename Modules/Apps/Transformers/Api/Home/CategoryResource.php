<?php

namespace Modules\Apps\Transformers\Api\Home;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'image' => $this->getFirstMediaUrl('images') != '' ? $this->getFirstMediaUrl('images') : url(setting('logo')),
            'has_sub_categories' => $this->children_count > 0 ? 1 : 0
        ];
    }
}
