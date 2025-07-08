<?php

namespace Modules\Apps\Entities;

use Carbon\Carbon;
use Modules\Apps\Transformers\Api\Home\{CourseResource, CategoryResource};
use Modules\Catalog\Entities\Slider;
use Modules\Catalog\Transformers\Api\SliderResource;
use Modules\Catalog\Entities\Category;
use Modules\Core\Traits\ScopesTrait;
use Illuminate\Database\Eloquent\Model;
use Modules\Courses\Entities\Course;
use Modules\Doctors\Entities\Doctor;
use Modules\Doctors\Transformers\Api\DoctorResource;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppHome extends Model
{
    use HasTranslations, SoftDeletes, ScopesTrait;

    const TYPES = [
        'sliders',
        'categories',
        'doctors',
        'courses',
        // 'description',
    ];
    protected $table = 'app_homes';
    protected $casts = [
        'classes' => 'array'
    ];
    protected $fillable = ["short_title", "title","description","type",'order','add_dates','start_at','end_at','status','classes','display_type','grid_columns_count'];
    public $translatable = ['title','short_title','description'];

    public function courses()
    {
        return $this->morphedByMany(Course::class, 'homable','homables');
    }

    public function sliders()
    {
        return $this->morphedByMany(Slider::class, 'homable','homables');
    }

    public function categories()
    {
        return $this->morphedByMany(Category::class, 'homable','homables');
    }

    public function doctors()
    {
        return $this->morphedByMany(Doctor::class, 'homable','homables');
    }

    static function typesForSelect($display_name_type = 'slider_type'){
        $array = [];
        foreach (self::TYPES as $type){
            $array[$type] = __('apps::dashboard.app_homes.form.'.$display_name_type.'.'.$type);
        }

        return $array;
    }

    static function getClassByType($type){

        switch ($type){
            case 'courses':
                return new Course();
            case 'sliders':
                return new Slider();
            case 'categories':
                return new Category();
            case 'doctors':
                return new Doctor();
        }
    }

    static function getClassNameByType($type){

        switch ($type){
            case 'courses':
                return 'courses';
            case 'sliders':
                return 'sliders';
            case 'categories':
                return 'categories';
            case 'doctors':
                return 'doctors';
        }
    }

    static function getTitleByType($type){

        switch ($type){
            case 'courses':
                return 'title';
            case 'sliders':
                return 'title';
            case 'categories':
                return 'title';
            case 'doctors':
                return 'name';
        }
    }


    public function scopePublished($query)
    {
        return $query->where('add_dates', 0)->orWhere(function ($q) {
            $q->where(function ($q) {

                $q->whereDate('start_at', '<=', Carbon::now())
                    ->orWhereNull('start_at');
            })->where(function ($q) {

                $q->whereDate('end_at', '>=', Carbon::now())
                    ->orWhereNull('end_at');
            });
        });
    }

    public function getResourceByType(){

        switch ($this->type){
            case 'categories':
                return CategoryResource::class;
            case 'courses':
                return CourseResource::class;
            case 'sliders':
                return SliderResource::class;
            case 'doctors':
                return DoctorResource::class;
        }
    }
}
