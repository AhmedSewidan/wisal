<?php
namespace Modules\Apps\Components\Livewire;

use Livewire\Component;

class CreateModel extends Component
{
    public $mainroute;
    public $formpath;
    public $model;
    public function render()
    {
        $model = $this->model;

        return view('apps::dashboard.components.livewire.create-model',[
            'mainRoute' => $this->mainroute,
            'formpath' => $this->formpath,
            'model' => new $model,
        ]);
    }
}
