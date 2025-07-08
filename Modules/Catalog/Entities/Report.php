<?php

namespace Modules\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\User\Entities\Client;

class Report extends Model
{
    use CrudModel;

    protected $table = 'reports';
    public $timestamps = true;
    
    protected $guarded = ['id'];

    /**
     * Get the parent reportable model (client, user, or ...).
     */
    public function reportable()
    {
        return $this->morphTo();
    }   
    
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}