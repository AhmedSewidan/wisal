<?php

namespace Modules\User\Entities;

use Modules\Catalog\Entities\Report;
use Modules\Core\Traits\Dashboard\CrudModel;
use Illuminate\Notifications\Notifiable;
use Modules\Notifications\Entities\Notification;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\DeviceToken\Traits\HasApiTokens;

class User extends Authenticatable implements HasMedia
{
    use CrudModel{
        __construct as private CrudConstruct;
    }

    use Notifiable , HasRoles , InteractsWithMedia,HasApiTokens;

    use SoftDeletes {
      restore as private restoreB;
    }
    protected $guard_name = 'admin';
    protected $dates = [
      'deleted_at'
    ];

    protected $fillable = [
        'name', 'email', 'password', 'mobile' , 'image', 'theme' , 'sidebar','horizontal'
    ];


    protected $hidden = [
        'password', 'remember_token',
    ];


    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function restore()
    {
        $this->restoreB();
    }

    /**
     * Get all reports made against this user.
     */
    public function reported()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function notifications(){
        return $this->morphMany(Notification::class , 'notifiable');
    }
}
