<?php

namespace Modules\Catalog\Entities;

use Setting;
use Illuminate\Database\Eloquent\Model;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\User\Entities\Client;
use Modules\User\Entities\User;

class ClientRequest extends Model
{
    use CrudModel;

    protected $table = 'client_requests';
    public $timestamps = true;
    
    protected $guarded = ['id'];
    protected $appends = ['amount'];

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'user_id',
        'status',
        'meeting_date',
        'meeting_url',
    ];
    
    protected $casts = [
        'status' => ClientRequestStatus::class,
        'meeting_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function sender()
    {
        return $this->belongsTo(Client::class, 'sender_id');
    }
    
    public function receiver()
    {
        return $this->belongsTo(Client::class, 'receiver_id');
    }
    
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'client_request_id');
    }
    
    public function payments()
    {
        return $this->hasMany(ClientRequestPayment::class, 'client_request_id');
    }

    public function countryAmount(bool $isEgyptian)
    {
        $amount = $isEgyptian ? 'requests.amount' : 'requests.amount_out_egypt';
        return Setting::get($amount);
    }

    public function amountWithEG()
    {
        return Setting::get('requests.amount_with_egyptian_pound');
    }

    public function checkClientInRequest()
    {
        $client = request()->user();
        return $this->sender_id === $client->id || $this->receiver_id === $client->id;
    }
    
    public function prepareRequestData($client)
    {
        $statusClass = ClientRequestStatus::class;
        $currentStatus = $this->status;
        $isSender = $this->sender_id == $client->id;

        $canPerformAction = $isSender 
            ? $statusClass::canSenderDoUpcomingAction($currentStatus)
            : $statusClass::canReceiverDoUpcomingAction($currentStatus);

        $upcomingStatus = $statusClass::upcomingStatus($currentStatus);
        $canFeedback = $statusClass::canFeedback($currentStatus);
        $alertMessage = $canPerformAction ? null : $statusClass::upcomingStatusAlert($upcomingStatus);
        $upcomingStatusVar = $canPerformAction ? $statusClass::toTitle($upcomingStatus) : null;
        $showMeetingData = $currentStatus == $statusClass::MEETING_WAITING;
        $accessPrivatePhotos = $statusClass::canAccessPrivatePhotos($currentStatus);
        $accessAccessPhone = $statusClass::canAccessPhones($currentStatus);

        if($upcomingStatus == $statusClass::ASK_FOR_PHOTOS_ACCESS){
            if($client->profile->gender == 'male'){ // Male should ask
                $alertMessage = null;
                $upcomingStatusVar = $statusClass::toTitle($statusClass::ASK_FOR_PHOTOS_ACCESS);
            } else {
                $alertMessage = $statusClass::upcomingStatusAlert($statusClass::ASK_FOR_PHOTOS_ACCESS);
                $upcomingStatusVar = null;
            }
        }elseif($upcomingStatus == $statusClass::ACCEPTED_PHOTOS_ACCESS){
            if($client->profile->gender == 'male'){ // Male should wait to accept
                $alertMessage = $statusClass::upcomingStatusAlert($statusClass::ACCEPTED_PHOTOS_ACCESS);
                $upcomingStatusVar = null;
            } else {
                $alertMessage = null;
                $upcomingStatusVar = $statusClass::toTitle($statusClass::ACCEPTED_PHOTOS_ACCESS);
            }
        }

        $payments = $this->payments()
            ->where('status', 'success')
            ->whereIn('type', ['sender', 'receiver'])
            ->pluck('type')
            ->toArray();

        $isClientAuthPaid = in_array($isSender ? 'sender' : 'receiver', $payments);
        $idOtherClientPaid = in_array($isSender ? 'receiver' : 'sender', $payments);

        if (
                $isClientAuthPaid && !$idOtherClientPaid 
                && $upcomingStatus === $statusClass::REQUEST_PAID
            ) {
            $alertMessage = __('Waiting for the other party to pay');
            $upcomingStatusVar = null;
        }
        $clientIsEgyptian = $client->profile->is_egyptian;

        return (object) [
            'id' => $this->id,
            'current_status' => $statusClass::toTitle($currentStatus),
            'upcoming_status' => $upcomingStatusVar,
            'alert' => $alertMessage,
            'country_amount' => $this->countryAmount($clientIsEgyptian),
            'feedback_status' => $canFeedback,
            'meeting_url' => $showMeetingData ? $this->meeting_url : null,
            'meeting_date' => $showMeetingData ? $this->meeting_date : null,
            'access_private_photos' => $accessPrivatePhotos,
            'access_phone' => $accessAccessPhone,
        ];
    }
}