<?php

namespace Modules\Core\Traits\Dashboard;

use Modules\Core\Traits\ScopesTrait;
use Modules\Courses\Entities\Course;
use Modules\Ecommerce\Entities\Product;
use Modules\Event\Entities\Event;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\MediaLibrary\InteractsWithMedia;

trait CrudModel
{
    use ScopesTrait;
    public $timestamps = true;
    protected static $logAttributes = [];
    protected static $logOnlyDirty = true;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    // public function getActivitylogOptions(): LogOptions
    // {
    //     return LogOptions::defaults()
    //     ->logAll()->logOnlyDirty()
    //     ->useLogName(auth()->check() ? auth()->user()->id : 'guest');
    //     // Chain fluent methods for configuration options
    // }

    public function getGuardName()
    {
        return $this->guard_name;
    }


    /*
     * Get the url of the image for the given conversionName
     * for first media for the given collectionName.
     * If no profile is given, return the source's url.
     */
    public function getCustomFirstMediaUrl(string $collectionName = 'default', string $conversionName = ''): string
    {
        if(in_array(InteractsWithMedia::class, class_uses($this))) {
    
            $url = $this->getFirstMediaUrl($collectionName, $conversionName);

            if(!$url) {
                if(app()->environment('production')){
                    return asset(setting('logo') ?? '/front/Logo.png');
                }else{
                    switch(get_called_class()){

                        case Course::class:
                            return asset('/front/img/courses/'.rand(1,5).'.png');
                        case Product::class:
                            return asset('/front/img/products/'.rand(1,2).'.png');
                        case Event::class:
                            return asset("/front/img/events/$collectionName-1.png");

                    }
                }
            }

            return $url == '' ? asset(setting('logo') ?? '/front/Logo.png') : $url;
        }

        return '';
    }
}
