<?php
namespace Modules\Apps\Components\Dashboard\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ButtonSpinner extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $title = "",public $display = "none")
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('apps::dashboard.components.layouts.btn-spinner');
    }
}
