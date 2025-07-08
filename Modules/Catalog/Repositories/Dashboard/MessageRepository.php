<?php

namespace Modules\Catalog\Repositories\Dashboard;

use Illuminate\Http\Request;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class MessageRepository extends CrudRepository
{
    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->with([
            'blockedIp',
            'client:id,name',
            'media' => function ($query) {
                $query->where('collection_name', 'messages_photos')
                    ->orderBy('created_at', 'desc');
            },
            'reply_media' => function ($query) {
                $query->where('collection_name', 'reply_photos')
                    ->orderBy('created_at', 'desc');
            }
        ]);

        if ($request->message_status) {
            $query->where('message_status', $request->message_status);
        }

        return $query;
    }
    
    public function prepareData(array $data, Request $request, $is_create = true,$model = null): array
    {
        if(!$is_create) {
            if ($request->hasFile('reply_photos')) {
                $model->clearMediaCollection('reply_photos');
                foreach ($request->file('reply_photos') as $photo) {
                    $model->addMedia($photo)->toMediaCollection('reply_photos');
                }
            }

            //TODO لحل مشكلة الحقول مؤقتا
            if($data['message'] == ''){
                $data['message'] = $model->message;
            }

            if($data['reply'] == ''){
                $data['reply'] = $model->reply;
            }
        }
        
        return $data;
    }
}
