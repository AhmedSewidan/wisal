<?php

namespace Modules\Catalog\Livewire\Dashboard;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Modules\Catalog\Entities\Message;
use Livewire\Component;

class MessagesHeaderComponent extends Component
{
    public $req = [];

    public $allMessages;
    public $inReviewMessages;
    public $publishedMessages;
    public $privateMessages;

    public function mount()
    {
        $this->loadMessages();
    }

    #[On('refresh-page')]
    public function loadMessages()
    {
        $counts = DB::table('messages')
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN message_status = 'in_review' THEN 1 ELSE 0 END) as in_review,
                SUM(CASE WHEN message_status = 'published' THEN 1 ELSE 0 END) as published,
                SUM(CASE WHEN message_status = 'private' THEN 1 ELSE 0 END) as private
            ")->first();

        $this->allMessages = $counts->total;
        $this->inReviewMessages = $counts->in_review;
        $this->publishedMessages = $counts->published;
        $this->privateMessages = $counts->private;
    }

    #[On('reset-req')]
    public function updateFilterReq($req){
        foreach($req as $key => $value) {
            $this->req[$key] = $value;
        }
    }

    public function submitMessageStatus($messageStatus)
    {
        $this->req['message_status'] = $messageStatus;
        $this->dispatch('submit-filter', req: $this->req);
    }

    public function render()
    {
        return view('catalog::livewire.dashboard.messages-header');
    }
}
