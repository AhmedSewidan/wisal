<?php
namespace Modules\Apps\Transformers\Api\Home;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $doctorImage = optional($this->doctor)->getFirstMediaUrl('images');
        return [
            'id' => $this->id,
            'title' => $this->title,
            'price' => $this->price,
            'description' => $this->description,
            'rate' => $this->rates()->count() ? number_format($this->rates()->avg('rate'),1) : '0.0',
            'image' => $this->getFirstMediaUrl('images') != '' ? $this->getFirstMediaUrl('images') : asset(setting('logo')),
            'client_complete_percentage' => $this->client_complete_percentage,
            'complete_status' => $this->complete_status,
            'client_status' => $this->client_status,
            'doctor' => optional($this->doctor)->name,
            'doctor_image' => $doctorImage != ''  ? $doctorImage : asset(setting('logo')),
        ];
    }
}
