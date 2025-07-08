<?php

namespace Modules\Apps\Entities;

use Modules\Core\Traits\ScopesTrait;
use Illuminate\Database\Eloquent\Model;
use Modules\Membership\Entities\Membership;
use Modules\Page\Entities\Page;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomSection extends Model
{
    use HasTranslations, SoftDeletes, ScopesTrait;

    protected $fillable = ["title", "status",'order','type','parent_id'];
    public $translatable = ['title'];

    public function values()
    {
        return $this->hasMany(CustomSectionValue::class);
    }

    public function value()
    {
        return $this->hasOne(CustomSectionValue::class);
    }

    public function children()
    {
        return $this->hasMany(CustomSection::class,'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(CustomSection::class,'parent_id');
    }

    public function pages()
    {
        return $this->morphedByMany(Page::class, 'sectionable','sectionables');
    }

    public function memberships()
    {
        return $this->morphedByMany(Membership::class, 'sectionable','sectionables');
    }
}
