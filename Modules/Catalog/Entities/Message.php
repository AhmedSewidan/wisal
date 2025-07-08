<?php

namespace Modules\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\User\Entities\Client;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Message extends Model implements HasMedia
{
    use CrudModel, InteractsWithMedia;

    protected $table = 'messages';
    public $timestamps = true;
    
    protected $guarded = ['id'];
    protected $appends = ['is_ip_blocked']; // Add computed field

    protected $fillable = [
        'client_id',
        'message',
        'reply',
        'ip_address',
        'message_status'  // in_review, published
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function blockedIp()
    {
        return $this->hasOne(BlockedIp::class, 'ip_address', 'ip_address');
    }
    
    public function getIsIpBlockedAttribute()
    {
        return $this->blockedIp !== null;
    }

    public function reply_media(): MorphMany
    {
        return $this->media()->where('collection_name', 'reply_photos');
    }

}