<?php

namespace Modules\Apps\Transformers\Api;

use  Illuminate\Http\Resources\Json\JsonResource;
use Modules\Catalog\Entities\Slider;
use Modules\Catalog\Transformers\Api\SliderResource;
use Modules\Catalog\Entities\{Category};
use Modules\Catalog\Entities\Brand;
use Modules\Courses\Entities\Course;
use Modules\Doctors\Entities\Doctor;

class HomeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            "id"   => $this->id ,
            'title' => $this->title,
            'short_title' => $this->short_title,
            'description' => $this->description,
            'display_type' => $this->display_type,
            'grid_columns_count' => $this->grid_columns_count,
        ];

        return $this->addSectionData($data);
    }

    public function addSectionData($data)
    {
        $type = $this->type;
        $resource = null;

        switch ($type){
            case 'categories':
                $model = !$this->$type()->count() ? new Category : Category::whereIn('id',$this->$type->pluck('id')->toArray());
                $records =  $model->active()->withCount(['children'])->MainCategories()->get();
                break;
            case 'courses':
                $model = !$this->$type()->count() ? new Course : Course::whereIn('id',$this->$type->pluck('id')->toArray());
                $records = $model->active()->with(['rates','doctor'])->orderByRaw("RAND()")->take(10)->get();
                break;
            case 'sliders':
                $slideQuery = $records =  Slider::whereIn('id', $this->$type->pluck('id')->toArray())
                ->active()->Published();

                if(count($this->$type->pluck('id')->toArray()) == 1){

                    $records =  $slideQuery->get();
                    $data['type'] = 'banar';
                    $resource = SliderResource::class;

                }else{

                    $records =  $slideQuery->orderBy('order')->get();
                }
                break;
            case 'doctors':
                $model = !$this->$type()->count() ? new Doctor : Doctor::whereIn('id',$this->$type->pluck('id')->toArray());
                $records = $model->active()->withCount(['cources'])->orderByRaw("RAND()")->take(10)->get();
                break;
            default:
                $records = $this->$type;
                break;
        }

        if(!isset($data['type']))
            $data['type'] = $type;
        
        if(!$resource)
            $resource = $this->getResourceByType();

        if(!isset($data['data'])){

            $data['data'] = $resource::collection($records);
        }
            
        return $data;
    }
}
