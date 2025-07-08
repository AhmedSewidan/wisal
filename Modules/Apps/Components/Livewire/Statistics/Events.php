<?php

namespace Modules\Apps\Components\Livewire\Statistics;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;

abstract class Events extends Component
{
    public $data = [];
    public $req = [];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->data = $this->data(); 
        $this->commitSetProperity();
    }


    public function rebuildScript(){}
    public function commitSetProperity(){}
    
    public abstract function data();

    #[On('submit-filter')]
    public function submitFilter($req)
    {
        $this->updateFilterReq($req);
        $this->loadData();
        $this->rebuildScript();
    }

    #[On('clear-filter')]
    public function clearFilter($req)
    {
        $this->updateFilterReq($req);
        $this->loadData();
        $this->rebuildScript();
    }

    private function updateFilterReq($req){
        foreach($req as $key => $value) {
            $this->req[$key] = $value;
        }
    }
}
