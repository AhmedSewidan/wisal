<?php
namespace Modules\Apps\Components\Dashboard\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Filter extends Component
{
    public function render(): View|Closure|string
    {
        return view('apps::dashboard.components.layouts.datatable-fiter');
    }
}
