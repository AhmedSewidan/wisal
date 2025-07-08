<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;

class Token extends Model 
{
    
    protected $table = 'tokens';
    public $timestamps = true;
    protected $fillable = ['client_id', 'token', 'os'];

    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}