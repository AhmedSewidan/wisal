<?php

namespace Modules\Core\Traits;

use Carbon\Carbon;

trait ScopesTrait
{
    public function scopeVisible($query)
    {
        return $query->where('hidden', false);
    }

    public function scopeHidden($query)
    {
        return $query->where('hidden', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeUnActive($query)
    {
        return $query->where('status', false);
    }

    public function scopeIsTrused($query)
    {
        return $query->where('is_trusted', true);
    }

    public function scopeOnlyDeleted($query)
    {
        return $query->onlyTrashed();
    }

    public function scopeWithDeleted($query)
    {
        return $query->withTrashed();
    }

    public function scopeUnexpired($query)
    {
        return $query->where('end_at', '>', date('Y-m-d'));
    }

    public function scopeExpired($query)
    {
        return $query->where('end_at', '<', date('Y-m-d'));
    }

    public function scopeStarted($query)
    {
        return $query->where('start_at', '<=', date('Y-m-d'));
    }

    public function scopeSuccessPayment($query)
    {
        return $query->where('success_status', 1);
    }

    public function scopeFailedOrderStatus($query)
    {
        return $query->where('failed_status', 1);
    }


    public function scopeAnyTranslation($query, $column, $slug)
    {
        return $query->where(function ($query) use ($slug, $column) {
            foreach (array_keys(config('laravellocalization.supportedLocales')) as $code) {
                $query->orWhere("{$column}->$code", $slug);
            }
        });
    }

    public function scopeAnyTranslationLike($query, $column, $slug)
    {
        foreach (array_keys(config('laravellocalization.supportedLocales')) as $code) {
            $query->orWhere("{$column}->$code", 'like', '%' . $slug . '%');
        }
        return $query;
    }



    public function scopeMonth($query)
    {
        return $query->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'));
    }

    public function scopeSubMonth($query)
    {
        return $query->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', date('Y'));
    }

    public function scopeSub7Days($query)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays(7));
    }

    public function scopeSub2Days($query)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays(2));
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', Carbon::today());
    }
}
