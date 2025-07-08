<?php

namespace Modules\Apps\Components\Dashboard\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ThSortable extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $sortKey)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('apps::dashboard.components.layouts.th-sortable');
    }
}
