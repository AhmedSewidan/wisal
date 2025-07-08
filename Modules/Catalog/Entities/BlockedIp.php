<?php

namespace Modules\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Traits\Dashboard\CrudModel;

class BlockedIp extends Model
{
    use CrudModel;

    protected $table = 'blocked_ips';
    public $timestamps = true;
    
    protected $guarded = ['id'];
}