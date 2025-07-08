<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;

class ClientNotification extends Model
{
    protected $table = 'client_notification';
    public $timestamps = true;
    protected $fillable = array('notification_id', 'client_id');
}
