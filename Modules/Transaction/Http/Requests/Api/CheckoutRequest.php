<?php

namespace Modules\Transaction\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Area\Entities\Country;
use Modules\Transaction\Entities\Transaction;

class CheckoutRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $tran = Transaction::find($this->transaction_id);
        $payemtMethods = implode(',',array_keys(config('hyperPay.active_payments')));
        $country = Country::where('phone_code',$this->phone_code)->first();

        $rules = [
            'country'  => 'required|exists:countries,id',
            'city_id'  => 'required_without:city_name|exists:cities,id',
            'city_name'  => 'required_without:city_id',
            'street1'  => 'required',
            'state'  => 'required',
            'zip_postal_code'  => 'required|numeric',

            'transaction_id' => 'required|exists:transactions,id',
            'payment_method' => 'required|in:'.$payemtMethods,
        ];

        if($tran?->type == 'order') {
            $rules['address'] = 'required';
            $rules['phone']  = 'required'. ($country ? "|phone:$country->iso2" : "");
            // $rules['otp'] = 'required';
            $rules['phone_code'] = 'required';
        }

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
