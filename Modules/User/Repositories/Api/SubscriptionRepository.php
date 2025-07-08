<?php

namespace Modules\User\Repositories\Api;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\User\Entities\Client;
use Modules\Catalog\Entities\Package;
use Modules\Transaction\Entities\Transaction;
use Modules\User\Entities\Subscription;
use Modules\User\Transformers\Api\SubscriptionResource;

class SubscriptionRepository
{
    protected $subscription;

    function __construct(Subscription $subscription, protected Package $package)
    {
        $this->subscription = $subscription;
    }

    public function listSubscriptions()
    {
        return $this->subscription
            ->with(['client', 'package'])
            ->where('client_id', request()->user()->id)
            ->orderByDesc('created_at')
            ->get();
    }

    public function requestSubscription(Client $client, $packageId, $payment = null)
    {
        DB::beginTransaction();
        try {
            $package = $this->package->find($packageId);

            $is_voda_insta = $payment == Transaction::VODA_INSTA;

            if($is_voda_insta){
                $billing_data = ['price' => $package->price_egp, 'currency' => 'EGP'];
            }else{
                $billing_data = ['price' => $package->countryPrice($client->profile->is_egyptian)];
            }
            
            if ($billing_data['price'] == 0 && $client->subscriptionHistory()->exists()) {
                DB::commit();
                return null;
            }

            $subscription = $client->subscriptionHistory()->create([
                'package_id' => $packageId,
                'client_id' => $client->id,
                'status'     => 'pending',
                'billing_data' => $billing_data,
                'max_likes_number' => $package->likes_number,
                'is_unlimited' => $package->unlimited_status,
                'expire_at' => Carbon::now()->addDays($package->period_in_days),
            ]);
            
            if ($billing_data['price'] == 0) {
                $subscription->status = 'active';
                $subscription->save();
            }
            
            DB::commit();
            return $subscription;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function confirmSubscription($subscriptionId)
    {
        try {
            $subscription = Subscription::find($subscriptionId);

            if ($subscription && $subscription->status == 'pending') {
                Subscription::where('client_id', $subscription->client_id)
                    ->where('status', 'active')
                    ->update(['status' => 'expired']);

                $subscription->update([
                    'status'    => 'active',
                    'expire_at' => Carbon::now()->addMonth(),
                ]);
                return new SubscriptionResource($subscription);
            }
            return null;
        } catch (\Exception $e) {
            return [false, __('Error requesting subscription')];
        }
    }
}
