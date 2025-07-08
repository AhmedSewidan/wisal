<?php

namespace Modules\User\Entities;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\Catalog\Entities\Ignore;
use Modules\Catalog\Entities\Report;
use Modules\Core\Traits\Dashboard\CrudModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\HasApiTokens;
use Modules\Catalog\Entities\Message;
use Modules\Catalog\Entities\ClientRequest;
use Modules\Category\Entities\CategoryValue;

class Client extends Authenticatable implements HasMedia
{
    use HasApiTokens, CrudModel, Notifiable, InteractsWithMedia, SoftDeletes;

    protected $table = 'clients';
    public $timestamps = true;

    protected $guarded = ['id'];

    const MIN_PRIVATE_PHOTOS = 3;

    protected $fillable = [
        'name',
        'phone_code',
        'phone',
        'email',
        'password',
        'status',
        'is_verified',
        'block_status',
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $dates = [
        'deleted_at'
    ];

    protected $casts = [
        'password' => 'hashed',
        'status' => 'boolean',
        'is_verified' => 'boolean',
    ];

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function categoryValues()
    {
        return $this->belongsToMany(CategoryValue::class, 'category_value_client', 'client_id', 'category_value_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function requests()
    {
        return ClientRequest::where('sender_id', $this->id)
            ->orWhere('receiver_id', $this->id);
    }

    public function sentRequests()
    {
        return $this->hasMany(ClientRequest::class, 'sender_id');
    }

    public function allIgnores()
    {
        return Ignore::where('ignorer_id', $this->id)
            ->orWhere('ignored_id', $this->id);
    }

    public function ignoredClients()  // clients that i ignored
    {
        return $this->belongsToMany(
            Client::class,
            'ignores',
            'ignorer_id',
            'ignored_id'
        );
    }

    public function ignorersClients()  // clients ignored me
    {
        return $this->belongsToMany(
            Client::class,
            'ignores',
            'ignored_id',
            'ignorer_id'
        );
    }

    public function receivedRequests()
    {
        return $this->hasMany(ClientRequest::class, 'receiver_id');
    }


    // subscriptions

    public function subscriptionHistory()
    {
        return $this->hasMany(Subscription::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')->latest();
    }

    /**
     * Get all reports made by this client.
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Get all reports made against this client.
     */
    public function reported()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    /**
     * Check if daily likes limit has been reached
     * 
     * @param int $maxNumLikes Maximum allowed likes per day
     * @return bool True if can like more, false if limit reached
     */
    public function hasDailyLikesRemaining($maxNumLikes)
    {
        $profile = $this->profile;
        
        // Check count if last like was before today
        if (!$profile->last_like || Carbon::parse($profile->last_like)->lt(Carbon::today())) {
            return true;
        }

        return $profile->likes_count < $maxNumLikes;
    }

    /**
     * Check if the client can send a like based on subscriptions
     * 
     * @return array Response array with status status and message
     */
    public function submitLike()
    {
        try {
            if( $this->profile->without_subscription ) { 
                return [
                    'status' => true,
                    'message' => '',
                    'subscription' => null
                ];
            }
                
            $validSubscription = Subscription::query()
                ->with(['package'])
                ->where('client_id', $this->id)
                ->where('status', 'active')
                ->orderBy('expire_at', 'asc')
                ->get()
                ->filter(function($subscription) {
                    return $subscription->can_send_like;
                })
                ->first();

            if (!$validSubscription) {
                $hasPaidSubscriptionHistory = Subscription::where('client_id', $this->id)
                    ->where('status', '!=', 'pending')
                    ->where('billing_data->price', '>', 0)
                    ->exists();
                    
                $message = $hasPaidSubscriptionHistory 
                    ? __('You cannot send requests please renew your subscription!!')
                    : __('Your free tour is over, to continue, please subscribe');
    
                return [
                    'status' => false,
                    'message' => $message,
                    'subscription' => false
                ];
            }

            $dailyLimit = $validSubscription->package->max_num_likes_per_day ?? 0;
            
            if (!$this->hasDailyLikesRemaining($dailyLimit)) {
                return [
                    'status' => false,
                    'message' => __('You have reached the maximum number of requests for today'),
                    'subscription' => true
                ];
            }

            $this->recordLike($validSubscription);
            return [
                'status' => true,
                'message' => '',
                'subscription' => true
            ];
        } catch (\Exception $e) {
            Log::error("Like submission failed in " . get_class($this) . " for client {$this->id} => " . $e->getMessage());
            return [
                'status' => false,
                'message' => __('An error occurred while processing your request'),
                'subscription' => null
            ];
        }
    }

    /**
     * Record a like action for the client
     * 
     * @param Subscription $validSubscription The valid subscription to record against
     * @return void
     */
    public function recordLike($validSubscription)
    {
        DB::transaction(function () use ($validSubscription) {
            $profile = $this->profile;
            
            // Reset count if last like was before today
            if (!$profile->last_like || Carbon::parse($profile->last_like)->lt(Carbon::today())) {
                $profile->likes_count = 0;
                $profile->save();
            }

            // Increment counts and update last like date
            $profile->increment('likes_count');
            $profile->last_like = Carbon::now();
            $profile->save();

            $validSubscription->increment('likes_count');
        });
    }

    public function hasSubscriptionNotFree()
    {
        //TODO
        /** this price is attribute of billing data array and expected to use it like 
         * ->where('price', '>', 0)
         * ->where('can_send_like', true)
        **/ 
        return Subscription::query()
            ->where('client_id', $this->id)
            ->where('status', 'active')
            ->get()
            ->filter(function ($subscription) {
                return $subscription->price > 0 && $subscription->can_send_like;
            })
            ->isNotEmpty();
    }

    public function notifications()
    {
        return $this->belongsToMany(
            Notification::class,
            'client_notification',
            'client_id',
            'notification_id',
        )->withTimestamps();
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($client) {

            $client->allIgnores()->delete();
            $client->requests()->delete();

            $client->clearMediaCollection();
        });
    }
}
