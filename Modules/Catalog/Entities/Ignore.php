<?php

namespace Modules\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Traits\Dashboard\CrudModel;

class Ignore extends Model
{
    use CrudModel;

    protected $table = 'ignores';
    public $timestamps = true;
    
    protected $guarded = ['id'];
}