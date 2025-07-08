<?php

namespace Modules\Apps\Components\Livewire\Statistics;

use Carbon\Carbon;
use Livewire\Component;

class Filter extends Component
{
    public $req = [];

    public function mount()
    {
        $this->req += [
            'start_date' => null,
            'end_date' => null
        ];
    }
    
    public function changeDateRange($req)
    {
        $from = Carbon::parse($req['from'])->startOfDay();
        $to   = Carbon::parse($req['to'])->endOfDay();

        $this->req['start_date'] = $from;
        $this->req['end_date']   = $to;

        $this->dispatch('submit-filter', req: $this->req);
    }

    public function clearFilter()
    {
        foreach($this->req as $key => $value) {
            $this->req[$key] = null;
        }

        $this->dispatch('clear-filter', req: $this->req);
    }

    public function render()
    {
        return view('apps::dashboard.components.livewire.statistics.filter');
    }

}
