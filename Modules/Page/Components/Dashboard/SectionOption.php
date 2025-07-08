<?php
 
namespace Modules\Page\Components\Dashboard;
 
use Illuminate\View\Component;

class SectionOption extends Component
{
 
    public $page,$section,$isChild,$childoptions,$class;
    /**
     * Create the component instance.   
     *
     */
    public function __construct($page = null, $section = null,$isChild = false, $childoptions = null, $class = '')
    {
        $this->page = $page;
        $this->section = $section;
        $this->isChild = $isChild;
        $this->childoptions = $childoptions;
        $this->class = $class;
    }
 
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|\Closure|string
     */
    public function render()
    {
        return view("page::dashboard.components.section-options");
    }
}