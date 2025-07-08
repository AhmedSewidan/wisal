<?php
namespace Modules\Apps\Components\Dashboard\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusInput extends Component
{
    public $name = '';
    public $checked = '';
    public $title = '';
    
    public function __construct($name = '', $checked = '', $title = '')
    {
        $this->name = $name;
        $this->checked = $checked;
        $this->title = $title;
    }

    public function render(): View|Closure|string
    {
        return view('apps::dashboard.components.layouts.status-input');
    }
}
