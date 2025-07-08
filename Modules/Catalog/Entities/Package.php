<?php

namespace Modules\Catalog\Entities;

use Modules\User\Entities\Client;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Modules\Core\Traits\Dashboard\CrudModel;

class Package extends Model
{
    use CrudModel, HasTranslations;

    public $translatable = ['title', 'description'];
    public $timestamps = true;

    protected $fillable = [
        'title',
        'description',
        'price',
        'price_out_egypt',
        'price_egp',
        'likes_number',
        'unlimited_status',
        'period_in_days',
        'max_num_likes_per_day'
    ];

    protected $casts = [
        'unlimited_status' => 'boolean',
        'price' => 'decimal:2',
        'price_out_egypt' => 'decimal:2',
        'price_egp' => 'decimal:2',

    ];

    public function countryPrice(bool $isEgyptian)
    {
        return $isEgyptian ? $this->price : $this->price_out_egypt;
    }

    public function scopeFreePackage($query, bool $isEgyptian)
    {
        $price = $isEgyptian ? 'price' : 'price_out_egypt';
        return $query->where($price, 0);
    }

}
