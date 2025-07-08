<?php

namespace Modules\Catalog\Livewire\Dashboard;


use Modules\Apps\Components\Livewire\DataTable;

class MessagesCardsComponent extends DataTable
{
    public function mount()
    {
        parent::mount();

        $this->req = array_merge($this->req, [
            'message_status' => 'in_review'
        ]);

        $this->dispatch('reset-req', $this->req);
    }

    public function render()
    {
        $controller = $this->controller;
        $controller = new $controller();
        $records = $controller->datatable($this->getRequest());

        $records['form_path'] = $this->create_form_path ?? "{$controller->view_path}.form";
        $records['mainRoute'] = $controller->mainRoute;
        $records['emptyModel'] = get_class($controller->model);
        $records['addnewstatus'] = $this->addnewstatus;
        
        return view('catalog::livewire.dashboard.messages-cards', $records);
    }
}
