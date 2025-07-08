<?php

namespace Modules\Transaction\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Catalog\Entities\ClientRequestPayment;
use Modules\User\Entities\Client;
use Modules\User\Entities\Subscription;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Transaction extends Model implements HasMedia
{
    use InteractsWithMedia;

    const PENDING = "pending";
    const PAID = "paid";
    const FAILED = "failed";

    const VODA_INSTA = "voda_insta";

    protected $guarded = ['id'];
    protected $casts = [
        'result' => 'array'
    ];

    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function transaction()
    {
        return $this->morphTo()->withDefault();
    }

    public function scopePendingVodaInsta($query)
    {
        return $query->where('status', 'pending')
            ->where('method', Transaction::VODA_INSTA);
    }
    

    public function user()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
