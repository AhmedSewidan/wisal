<?php

namespace Modules\Apps\Components\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class UpdateModel extends Component
{
    public $mainroute;
    public $formpath;
    public $modelid;
    public $modelClass;
    public $model = null;
    protected $modelData = [];

    protected function rules()
    {
        return [
            'modelData.*' => 'nullable',
        ];
    }

    public function mount($mainroute, $formpath, $modelClass)
    {
        $this->mainroute = $mainroute;
        $this->formpath = $formpath;
        $this->modelClass = $modelClass;
    }

    #[On('loadModel')]
    public function loadModel($modelid)
    {
        $this->modelid = $modelid;

        try {
            if (class_exists($this->modelClass)) {
                $modelInstance = new $this->modelClass;
                $repository = new CrudRepository($modelInstance);
                $model = $repository->findById($modelid);

                // Convert model to array and store in modelData
                if ($model) {
                    $this->modelData = $model->toArray();
                    // Create a basic model object for form binding
                    $this->model = (object) $this->modelData;
                }
            } else {
                $this->model = null;
                $this->modelData = [];
                session()->flash('error', 'Model class not found');
            }
        } catch (\Exception $e) {
            $this->model = null;
            $this->modelData = [];
            session()->flash('error', 'Error loading model: ' . $e->getMessage());
        }
    }

    public function getModelAttribute($key)
    {
        return $this->modelData[$key] ?? null;
    }

    public function closeModal()
    {
        $this->reset(['model', 'modelid', 'modelData']);
        $this->dispatch('modalClosed');
    }

    public function render()
    {
        return view('apps::dashboard.components.livewire.update-model', [
            'mainRoute' => $this->mainroute,
            'formpath' => $this->formpath,
            'model' => $this->model,
            'modelid' => $this->modelid,
            'modelData' => $this->modelData,
        ]);
    }
}
