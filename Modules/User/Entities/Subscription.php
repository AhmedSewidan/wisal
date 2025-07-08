<?php

namespace Modules\User\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Modules\Catalog\Entities\Package;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\Transaction\Entities\Transaction;

class Subscription extends Model
{
    use CrudModel;

    public $timestamps = true;
    protected $guarded = ['id'];

    protected $casts = [
        'billing_data' => 'array',
        'is_unlimited' => 'boolean'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class)->withDefault([
            'name' => __('Not found'),
        ]);
    }

    public function package()
    {
        return $this->belongsTo(Package::class)->withDefault([
            'title' => __('Not found'),
        ]);
    }

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transaction');
    }

    public function scopePendingTransactions($query)
    {
        $query->where('status', 'pending')->whereHas('transaction', function ($query) {
            $query->pendingVodaInsta();
        });
    }

    public function getIsExpiredAttribute()
    {
        return Carbon::now()->gt($this->expire_at) && $this->status === 'active';
    }

    public function getPriceAttribute()
    {
        return $this->billing_data['price'] ?? 0;
    }

    /**
     * Check if the subscription can send a like.
     */
    public function getCanSendLikeAttribute()
    {
        $expireDate = Carbon::parse($this->expire_at)->endOfDay(); 
        $isActiveAndNotExpired = Carbon::now()->lt($expireDate) && $this->status === 'active';

        $canSendLike = $this->is_unlimited || $this->likes_count < $this->max_likes_number;

        return $isActiveAndNotExpired && $canSendLike;
    }
}