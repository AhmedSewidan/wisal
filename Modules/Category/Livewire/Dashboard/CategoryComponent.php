<?php

namespace Modules\Category\Livewire\Dashboard;

use Livewire\Attributes\On;
use Modules\Category\Entities\Category;
use Livewire\Component;
use Modules\Apps\Traits\HasPermissions;

class CategoryComponent extends Component
{
    use HasPermissions;
    
    public $editModel = false;

    public function mount()
    {
        $this->mountHasPermissions();
    }

    #[On('refresh-page')]
    public function render()
    {
        $categories = Category::all();
        return view('category::livewire.dashboard.category', compact('categories'));
    }
}
