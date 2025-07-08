
<div class="row">
    @foreach ($model->getMedia('messages_photos') as $photo)
            <div class="col-lg-3">
                <img src="{{ $photo->getUrl() }}" alt="{{ $photo->name }}" class="img-thumbnail">
            </div>
    @endforeach
</div>

{!! field()->textarea(
    'message',
    __('Message'),
    $model->message,
    ['class'=>'form-control']
 ) !!}

{!! field()->textarea(
    'reply',
    __('Reply'),
    $model->reply,
    ['class'=>'form-control']
 ) !!}

{!! field()->select(
    'message_status',
    __('Message Status'),
    [
            'in_review' => __('In Review'),
            'published' => __('Publish'),
            'private' => __('Private'),
        ],
    $model->message_status ?? old('message_status'),
) !!}
