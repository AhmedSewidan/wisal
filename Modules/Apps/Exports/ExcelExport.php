<?php

namespace Modules\Apps\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExcelExport  implements FromView
{
   
    public function __construct(public $data)
    {
       // 
    }
    
    public function view(): View
    {
        return view('apps::dashboard.components.livewire.export', [
            'data' => $this->data
        ]);
    }
}
