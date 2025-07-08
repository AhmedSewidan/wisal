<?php
namespace Modules\Apps\Components\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class Filter extends Component
{
    public $req = [];
    public $slot = '';

    public $showDateRange = true;
    public $showStatus = true;
    public $showDeleted = true;
 
    public function mount()
    {
        $this->req += [
            'deleted' => false,
            'from' => null,
            'to' => null,
            'status' => true,
        ];
    }

    #[On('change-date-range')] 
    public function changeDateRange($from,$to)
    {
        $this->req['from'] = $from;
        $this->req['to'] = $to;
        $this->dispatch('submit-filter',req: $this->req); 
    }

    public function clearFilter()
    {
        foreach($this->req as $key => $value) {
            $this->req[$key] = null;
        }
        
        $this->dispatch('clear-filter',req: $this->req); 
    }
    
    public function render()
    {
        return view('apps::dashboard.components.livewire.filter');
    }
}
