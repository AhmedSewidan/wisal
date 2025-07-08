<?php

namespace Modules\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\User\Entities\Client;

class Feedback extends Model
{
    use CrudModel;

    protected $table = 'feedbacks';
    public $timestamps = true;
    
    protected $guarded = ['id'];

    public function feedbackable()
    {
        return $this->morphTo();
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}