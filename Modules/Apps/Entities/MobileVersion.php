<?php

namespace Modules\Apps\Entities;

use Illuminate\Database\Eloquent\Model;

class MobileVersion extends Model
{
    protected $table = 'mobile_versions';
    protected $fillable = ["system", "version","production_status",'last_version'];
}
