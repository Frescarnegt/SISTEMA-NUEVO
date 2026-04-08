<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\SedeTrasladoDetalle;
use App\Exports\SedeTrasladoDetallesExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class SedeTrasladoDetallesTable extends DataTableComponent
{
    //protected $model = SedeTrasladoDetalle::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('sedeTrasladoDetalles');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('sedeTrasladoDetalles',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = SedeTrasladoDetalle::query();

        if(session()->get('sedeTrasladoDetalles')){
            $this->id = session()->get('sedeTrasladoDetalles')['id'];
            $this->relation_name = session()->get('sedeTrasladoDetalles')['relation_name'];
            $this->type = session()->get('sedeTrasladoDetalles')['type'];
        }

        if($this->id != null && $this->relation_name != null){
            if($this->type == 'BelongsToMany'){
                $id = $this->id;
                $query = $query->with($this->relation_name.'s')->whereHas($this->relation_name.'s', function (Builder $query) use ($id){
                    $query->where('id', $id);
                });
            }

            if($this->type == 'HasMany'){
                $query = $query->with($this->relation_name)->where('sede_traslado_id', $this->id);
            }
        }

        if(session()->get('sedeTrasladoDetalles')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query; 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        SedeTrasladoDetalle::find($id)->delete();
        Flash::success('Sede Traslado Detalle deleted successfully.');
        return redirect(route('sedeTrasladoDetalles.index'));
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
    //    return Excel::download(new SedeTrasladoDetalleExport($selected), 'sedeTrasladoDetalles.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Sede Traslado", "sede_traslado_id")
                ->sortable()
                ->searchable(),
            Column::make("Producto", "producto.corte.name")
                ->sortable()
                ->searchable(),
            Column::make("Peso", "peso")
                ->sortable()
                ->searchable(),
            Column::make("Peso Real", "peso_real")
                ->sortable()
                ->searchable(),
            Column::make("Peso Recibido", "peso_recibido")
                ->sortable()
                ->searchable(),
            Column::make("Fecha", "fecha")
                ->sortable()
                ->searchable(),
            Column::make("Fecha Completado", "fecha_completado")
                ->sortable()
                ->searchable(),
            Column::make("Fecha Enviado", "fecha_enviado")
                ->sortable()
                ->searchable(),
            Column::make("Fecha Recibido", "fecha_recibido")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('sedeTrasladoDetalles.show', $row->id),
                    'editUrl' => route('sedeTrasladoDetalles.edit', $row->id),
                    'editPermission' => 'sedeTrasladoDetalles.edit',
                    'deletePermission' => 'sedeTrasladoDetalles.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
