<?php

namespace Modules\Category\Entities;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
use Modules\Core\Traits\Dashboard\CrudModel;

class CategoryValue extends Model implements HasMedia
{
    use HasTranslations, CrudModel, InteractsWithMedia;

    protected $table = 'category_values';
    public $timestamps = true;

    protected $guarded = ['id'];

    public $translatable = ['value'];

    protected $fillable = [
        'category_id',
        'value'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
