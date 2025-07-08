<?php

namespace Modules\Area\Entities;

use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Core\Traits\ScopesTrait;
use Nnjeim\World\Models\Traits\CountryRelations;
use Spatie\Translatable\HasTranslations;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use SoftDeletes, ScopesTrait;

    use CountryRelations, HasTranslations;

    protected $guarded = [];
    public $translatable = ['name','title'];

    public $timestamps = true;

    /**
     * Get the table associated with the model.
     *
     * @return string
     */
    public function getTable(): string
    {
        return config('world.migrations.countries.table_name', parent::getTable());
    }
}
