<?php

namespace Modules\Apps\Entities;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Modules\Core\Traits\Dashboard\CrudModel;

class Contact extends Model implements HasMedia
{
    use CrudModel, InteractsWithMedia;

    const CONTACT_CATEGORIES = [
        'memberships'=> [
            'title' => [
                'ar' => 'عضويات',
                'en' => 'Memberships',
            ],
            'key' => 'memberships',
        ],
        'training'=> [
            'title' => [
                'ar' => 'تدريب',
                'en' => 'Training',
            ],
            'key' => 'training',
        ],
        'tawteen'=> [
            'title' => [
                'ar' => 'توطين',
                'en' => 'Tawteen',
            ],
            'key' => 'tawteen',
        ],
        'sales'=> [
            'title' => [
                'ar' => 'المبيعات',
                'en' => 'Sales',
            ],
            'key' => 'sales',
        ],
        'other'=> [
            'title' => [
                'ar' => 'أخرى',
                'en' => 'Other',
            ],
            'key' => 'other',
        ],
    ];
    protected $table = 'contacts';

    protected $guarded = ['id'];
}
