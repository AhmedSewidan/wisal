<?php

namespace Modules\Page\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Apps\Entities\CustomSection;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\Core\Traits\HasTranslations;
use Modules\Page\Traits\ClearsResponsePagesCache;
use Modules\Core\Traits\HasSlugTranslation;

class Page extends Model
{
    use CrudModel , SoftDeletes, HasTranslations,ClearsResponsePagesCache,HasSlugTranslation;

    protected $fillable = ['header_menu','status', 'type', 'page_id','description', 'title', 'slug', 'seo_description', 'seo_keywords'];
    public $translatable = [ 'title', 'slug'];

    protected $casts = [
        'header_menu' => 'array',
    ];

    const HEADER_MENU = ['as_home_page','main_header','url_menu_in_footer','about_mdtech_menu'];

    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    
    public function frontSections()
    {
        return $this->morphToMany(CustomSection::class, 'sectionable','sectionables')->with("values")->whereNull('parent_id');
    }

    static function getHeaderMenu(){
        $result = [];

        foreach (static::HEADER_MENU as $value) {
            $result[$value] = __("page::api.header_menu.$value");
        }

        return $result;
    }
}

