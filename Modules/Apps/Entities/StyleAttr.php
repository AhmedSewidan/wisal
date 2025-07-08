<?php

namespace Modules\Apps\Entities;

use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class StyleAttr extends Model
{
    use HasTranslations;
    protected $fillable = ["label", "type","var_name"];
    public $translatable = ['label'];
}
