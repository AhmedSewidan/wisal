<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\Client;

class Notification extends Model
{
    protected $table = 'notifications';
    public $timestamps = true;
    protected $fillable = array( 'title', 'body');

    public function notificable()
    {
        return $this->morphTo();
    }

    public function clients()
    {
        return $this->belongsToMany(
            Client::class,
            'client_notification',
            'notification_id',
            'client_id'
        )->withTimestamps();
    }
}
