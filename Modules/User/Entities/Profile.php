<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Area\Entities\State;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\Area\Entities\Country;

class Profile extends Model
{
    use CrudModel;

    protected $table = 'profiles';
    public $timestamps = true;
    
    protected $guarded = ['id'];

    protected $fillable = [
        'client_id',
        'state_id',
        'length',
        'national_id',
        'age',
        'gender',
        'education',
        'bio',
        'likes_count',
        'image_status',
        'year_of_birth',
        'job',
        'last_like'
    ];

    public function getAgeAttribute()
    {
        return $this->year_of_birth ? (now()->year - $this->year_of_birth) : null;
    }

    public static function calculateYearOfBirth($age)
    {
        return $age ? (now()->year - $age) : null;
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function country()
    {
        return $this->hasOneThrough(
            Country::class, 
            State::class, 
            'id',        
            'id',
            'state_id', 
            'country_id'
        );
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function getWithoutSubscriptionAttribute()
    {
        return $this->country?->iso2 == "EG" && $this->gender == "female";
    }

    /**
     * Check if the user is Egyptian
     * the get attribute name is is_egyptian
     * @return bool
     */
    public function getIsEgyptianAttribute(): bool
    {
        return $this->country?->iso2 == "EG";
    }
}