<?php
namespace Modules\Setting\Transformers\Api;
use  Setting;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */

    public function toArray($request)
    {
        $client = auth()->guard('client')->user() ?? null;
        
        return [
            'requests'         => Setting::get('requests'),
            'contact_us'       => Setting::get('contact_us'),
            'transactions'     => Setting::get('transactions'),
            'meeting_amount'   => $client?->profile?->is_egyptian ?  Setting::get('requests.amount_with_egyptian_pound') 
            : null, // this is amount for voda or insta payments for egyptians
        ];
    }
}
