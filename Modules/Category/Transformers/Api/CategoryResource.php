<?php

namespace Modules\Category\Transformers\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            'id'               => $this->id,
            'title'            => $this->title,
            'question'         => $this->question,
            'max_num_choices'  => $request->has('type') && $request->type === 'filter' ? $this->max_num_choices_in_filter : $this->max_num_choices,
            'category_values'  => CategoryValueResource::collection($this->categoryValues),
        ];
    }
}
