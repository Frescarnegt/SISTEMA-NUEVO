<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\AgenciaVirtuale;
use App\Exports\AgenciaVirtualesExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class AgenciaVirtualesTable extends DataTableComponent
{
    //protected $model = AgenciaVirtuale::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('agenciaVirtuales');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('agenciaVirtuales',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = AgenciaVirtuale::query();

        if(session()->get('agenciaVirtuales')){
            $this->id = session()->get('agenciaVirtuales')['id'];
            $this->relation_name = session()->get('agenciaVirtuales')['relation_name'];
            $this->type = session()->get('agenciaVirtuales')['type'];
        }

        if($this->id != null && $this->relation_name != null){
            if($this->type == 'BelongsToMany'){
                $id = $this->id;
                $query = $query->with($this->relation_name.'s')->whereHas($this->relation_name.'s', function (Builder $query) use ($id){
                    $query->where('id', $id);
                });
            }

            if($this->type == 'HasMany'){
                $query = $query->with($this->relation_name)->where($this->relation_name.'_id', $this->id);
            }
        }

        if(session()->get('agenciaVirtuales')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query; 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        AgenciaVirtuale::find($id)->delete();
        Flash::success('Agencia Virtuale deleted successfully.');
        return redirect(route('agenciaVirtuales.index'));
        $this->dispatch('refreshDatatable');
    }

    public function configure(): void{
        $this->setPrimaryKey('id');

        $this->setTableAttributes([
            'class' => 'table-bordered table-sm table-hover table-striped',
        ]);

        $this->setTheadAttributes([
            'default' => true,
            'class' => 'bg-primary text-white'
        ]);

        $this->setThAttributes( function($column) {
            return [
                'class' => 'text-white px-1',
                'style' => 'font-size: 0.6rem; text-align: center'
            ];
        });

        $this->setTdAttributes( function($column) {
            return [
                'class' => 'px-1',
                'style' => 'font-size: 0.75rem'
            ];
        });

        $this->setSortDesc('id');
    }

    public function bulkActions(): array
    {
       return [
           'export' => 'Export',
       ];
    }

    //public function export()
    //{
    //    $selected = $this->getSelected();
    
    //    $this->clearSelected();
    //    return Excel::download(new AgenciaVirtualeExport($selected), 'agenciaVirtuales.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Nit", "nit")
                ->sortable()
                ->searchable(),
            Column::make("Endpoint", "endpoint")
                ->sortable()
                ->searchable(),
            // Column::make("Password", "password")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Password Fel", "password_fel")
            //     ->sortable()
            //     ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('agenciaVirtuales.show', $row->id),
                    'editUrl' => route('agenciaVirtuales.edit', $row->id),
                    'editPermission' => 'agenciaVirtuales.edit',
                    // 'deletePermission' => 'agenciaVirtuales.delete',
                    // 'recordId' => $row->id,
                ])
            )
        ];
    }
}
