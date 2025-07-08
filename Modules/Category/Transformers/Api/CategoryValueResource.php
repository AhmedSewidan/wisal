<?php

namespace Modules\Category\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryValueResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $is_selected = $request->user('client')?->categoryValues()
        ->where("category_value_id",$this->id)->exists() ?? false;

        return [
            'id'           => $this->id,
            'value'        => $this->value,
            'title'        => $this->category->title,
            'is_selected'  => $is_selected,
        ];
    }
}
