<?php

namespace Modules\Authentication\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class OtpRequest extends Model
{
    protected $fillable = ['otp', 'mobile', 'phone_code'];
    
    const OTP_EXPIRATION_TIME = 5;

    public function getIsExpiredAttribute()
    {
        return Carbon::now()
            ->gte( Carbon::parse($this->updated_at)
            ->addMinutes(self::OTP_EXPIRATION_TIME) );
    }
}
