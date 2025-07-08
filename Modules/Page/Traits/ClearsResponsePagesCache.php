<?php

namespace Modules\Page\Traits;

use Illuminate\Support\Facades\Artisan;
use Spatie\ResponseCache\Facades\ResponseCache;

trait ClearsResponsePagesCache
{
    public static function bootClearsResponseCache()
    {
        self::created(function () {
            ResponseCache::clear(['api-pages']);
            Artisan::call('cache:clear');
        });

        self::updated(function () {
            ResponseCache::clear(['api-pages']);
            Artisan::call('cache:clear');
        });

        self::deleted(function () {
            ResponseCache::clear(['api-pages']);
            Artisan::call('cache:clear');
        });
    }
}