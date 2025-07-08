<?php

namespace Modules\Area\Entities;

use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Core\Traits\ScopesTrait;
use Nnjeim\World\Models\Traits\StateRelations;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use SoftDeletes, ScopesTrait,StateRelations, HasTranslations;

    public $translatable 	= [ 'name','title' ];
	protected $guarded = [];
    public $timestamps = true;

	/**
	 * Get the table associated with the model.
	 *
	 * @return string
	 */
	public function getTable(): string
	{
		return config('world.migrations.states.table_name', parent::getTable());
	}
}
