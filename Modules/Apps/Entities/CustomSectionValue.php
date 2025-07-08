<?php

namespace Modules\Apps\Entities;

use Modules\Core\Traits\ScopesTrait;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class CustomSectionValue extends Model implements HasMedia
{
    use  ScopesTrait,InteractsWithMedia;

    protected $fillable = ["values", "custom_section_id",'order'];
    protected $casts = [
        'values' => 'array',
    ];

    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function section()
    {
        return $this->belongsTo(CustomSection::class,'custom_section_id');
    }
}
