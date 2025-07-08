<?php

namespace Modules\Authentication\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\Client;

class BlockHistory extends Model
{
    protected $table = 'block_history';

    protected $fillable = ['type', 'client_id','is_show'];
    
    const TYPES = ['root','developer_options','screen_mirror'];

    public function client()
    {
        return $this->belongsTo(Client::class,'client_id');
    }
}
