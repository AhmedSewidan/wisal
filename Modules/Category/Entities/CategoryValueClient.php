<?php

namespace Modules\Category\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\User\Entities\Client;

class CategoryValueClient extends Model
{
    use CrudModel;

    protected $table = 'category_value_client';
    public $timestamps = true;
    
    protected $guarded = ['id'];

    protected $fillable = [
        'client_id',
        'category_value_id'
    ];

    public function categoryValue()
    {
        return $this->belongsTo(CategoryValue::class, 'category_value_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

}
