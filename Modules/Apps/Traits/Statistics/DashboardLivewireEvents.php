<?php

namespace Modules\Apps\Traits\Statistics;

use Carbon\Carbon;
use Livewire\Attributes\On;

trait DashboardLivewireEvents
{
    public $req = [];

    #[On('update-date-range')]
    public function changeDateRange($req)
    {
        $from = Carbon::parse($req['from'])->startOfDay();
        $to   = Carbon::parse($req['to'])->endOfDay();

        $this->req = [
            'start_date' => $from,
            'end_date' => $to
        ];
        $this->dispatch('renew-data');
    }

    #[On('clear-filter')] 
    public function clearFilter($req)
    {
        foreach($req as $key => $value) {
            $this->req[$key] = $value;
        }
        $this->dispatch('renew-data');
    }
}
