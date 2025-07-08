<?php
namespace Modules\Apps\Components\Livewire;

use Livewire\Component;
use Illuminate\Http\Request;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Apps\Exports\ExcelExport;
use Modules\Apps\Traits\HasPermissions;

class DataTable extends Component
{
    use WithPagination, HasPermissions;

    public $dataTables_length = [5,10,20,50,100,200,500];

    public $controller;
    public $addnewstatus = true;
    public $deleteAllStatus = true;

    public $req = [];
    public $create_form_path = null;
    public $export = false;

    public function mount()
    {
        $this->mountHasPermissions();
        $this->setDefaultFilter(false);
    }


    #[On('submit-export')]
    public function submitExport()
    {
        $controller = $this->controller;
        $controller = new $controller();
        $records = $controller->dataForExport($this->getRequest());

         // Get the class name
         $className = basename(str_replace('\\', '/', get_class($controller)));

         // Convert to lowercase and remove "Controller"
         $modelName = strtolower(str_replace('Controller', '', $className));

        return Excel::download(new ExcelExport([
            "data"=> $records,
            "header_cols" => "{$controller->view_path}.table-header",
            "table_row" => "{$controller->view_path}.table-row",
            "mainRoute" => $controller->mainRoute,
        ]), "$modelName.xlsx");
    }

    #[On('submit-filter')]
    public function submitFilter($req)
    {
        $this->updateFilterReq($req);
        $this->filter();
    }

    #[On('clear-filter')]
    public function clearFilter($req)
    {
        $this->updateFilterReq($req);
        $this->filter();
    }

    public function filter()
    {
        $this->resetPage();
    }

    #[On('refresh-page')]
    public function refreshPage()
    {
        $this->setPage($this->getPage());
    }

    #[On('change-sort-key')]
    public function changeSortKey($sortKey)
    {
        if(isset($this->req['order_by']) && $this->req['order_by'] == $sortKey){
            $sortDir = isset($this->req['order_dir']) && $this->req['order_dir'] == 'asc' ? "desc" : "asc";
        }else{
            $sortDir = 'asc';
        }
        $this->updateFilterReq( [
            'order_by' => $sortKey,
            'order_dir' => $sortDir,
        ]);
    }

    public function render()
    {
        $controller = $this->controller;
        $controller = new $controller();
        $records = $controller->datatable($this->getRequest());

        $records['header_cols'] = "{$controller->view_path}.table-header";
        $records['table_row'] = "{$controller->view_path}.table-row";
        $records['form_path'] = $this->create_form_path ?? "{$controller->view_path}.form";
        $records['mainRoute'] = $controller->mainRoute;
        $records['emptyModel'] = get_class($controller->model);
        $records['addnewstatus'] = $this->addnewstatus;

        // $records = $this->setTotalCounters($records);

        return view('apps::dashboard.components.livewire.datatable', $records);
    }

    public function getRequest(){
        $request = new Request;

        foreach(request()->all() as $key => $value){

            $request->merge([$key => $value]);
        }

        $request->merge($this->req);
        return $request;
    }

    public function updateFilterReq($req){
        foreach($req as $key => $value) {
            $this->req[$key] = $value;
        }
    }

    public function setDefaultFilter($refreshData = true){

        $this->req = [
            'search' => null,
            'length' => 10,
            'from' => request()->from ?? null,
            'to' =>  request()->to ?? null,
        ];

        $this->req = [...$this->req,...request()->all()];

        if($refreshData) $this->resetPage();
    }

    private function setTotalCounters($records){

        $records['showing_to_count'] = $this->getPage() * $this->req['length'];
        $records['showing_to_count'] = $records['showing_to_count'] > $records['recordsTotal'] ? $records['recordsTotal'] : $records['showing_to_count'];
        $records['showing_from_count'] = ($records['showing_to_count'] - $this->req['length']) + 1;
        $records['showing_from_count'] = $records['showing_from_count']  > 0 ? $records['showing_from_count'] : 1;
        return $records;
    }
}
