<?php

namespace Modules\Apps\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Traits\ScopesTrait;

class DeviceCheck extends Model
{
    use ScopesTrait;
    protected $table = 'device_checks';
    protected $fillable = ["operator", "key","value",'status'];
}
