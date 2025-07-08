<?php

namespace Modules\Category\Entities;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Modules\Core\Traits\Dashboard\CrudModel;

class Category extends Model
{
    use HasTranslations, CrudModel;

    protected $table = 'categories';
    public $timestamps = true;
    
    protected $guarded = ['id'];
    public $translatable = ['title', 'question'];

    protected $fillable = [
        'title',
        'question',
        'max_num_choices',    // in registeration
        'max_num_choices_in_filter',
        'show_in_register',
        'show_in_filter',
    ];
  
    protected $casts = [
        'show_in_register' => 'boolean',
        'show_in_filter' => 'boolean',
    ];

    public function categoryValues()
    {
        return $this->hasMany(CategoryValue::class);
    }
}
