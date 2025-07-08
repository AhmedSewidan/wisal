<?php
namespace Modules\Apps\Components\Livewire;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TableOptions extends Component
{
    public $mainroute = '';
    public $model = null;
    public $editstatus = true;
    public $deletetatus = true;
    
    public function __construct($mainroute, $model, $editstatus = true, $deletetatus = true)
    {
        $this->mainroute = $mainroute;
        $this->model = $model;

        $this->editstatus = $editstatus;
        $this->deletetatus = $deletetatus;
    }

    public function render(): View|Closure|string
    {
        return view('apps::dashboard.components.livewire.table-options');
    }
}
