<?php

namespace Modules\Catalog\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Core\Traits\Dashboard\CrudModel;
use Modules\Transaction\Entities\Transaction;
use Modules\User\Entities\Client;

class ClientRequestPayment extends Model
{
    use CrudModel;

    protected $table = 'client_request_payments';
    public $timestamps = true;
    
    protected $guarded = ['id'];

    protected $fillable = [
        'client_request_id',
        'amount',
        'type',   //  sender, receiver
        'status' //  pending, success, failed
    ];

    public function request()
    {
        return $this->belongsTo(ClientRequest::class, 'client_request_id');
    }
    
    public function senderClient()
    {
        return $this->hasOneThrough(
            Client::class,
            ClientRequest::class,
            'id',
            'id',
            'client_request_id',
            'sender_id'
        )->withDefault([
            'name' => __('Not found')
        ]);
    }
    
    public function receiverClient()
    {
        return $this->hasOneThrough(
            Client::class,
            ClientRequest::class,
            'id',
            'id',
            'client_request_id',
            'receiver_id'
        )->withDefault([
            'name' => __('Not found')
        ]);
    }
    
    public function getClientAttribute()
    {
        return $this->type === 'sender' 
            ? $this->senderClient 
            : $this->receiverClient;
    }
    
    public function getOtherClientAttribute()
    {
        return $this->type === 'sender' 
            ? $this->receiverClient 
            : $this->senderClient;
    }

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transaction');
    }

    public function scopePendingTransactions($query)
    {
        $query->where('status', 'pending')
            ->whereHas('transaction', function ($query) {
                $query->pendingVodaInsta();
            });
    }
    
    public function successPayment()
    {
        try {
            $this->update(['status' => 'success']);

            $typeOfOtherClient = $this->type === 'sender' ? 'receiver' : 'sender';
            $clientRequest = $this->request;
    
            $isOtherClientPaid = $clientRequest->payments()
                ->where('type', $typeOfOtherClient)
                ->where('status', 'success')
                ->exists();
    
            if ($isOtherClientPaid) {
                $clientRequest->status = ClientRequestStatus::REQUEST_PAID->value;
                $clientRequest->save();
            }

            return true;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}