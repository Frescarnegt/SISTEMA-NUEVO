<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\CotizacionDetalle;
use App\Exports\CotizacionDetallesExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class CotizacionDetallesTable extends DataTableComponent
{
    //protected $model = CotizacionDetalle::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('cotizacionDetalles');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('cotizacionDetalles',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = CotizacionDetalle::query();

        if(session()->get('cotizacionDetalles')){
            $this->id = session()->get('cotizacionDetalles')['id'];
            $this->relation_name = session()->get('cotizacionDetalles')['relation_name'];
            $this->type = session()->get('cotizacionDetalles')['type'];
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

        if(session()->get('cotizacionDetalles')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query; 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        CotizacionDetalle::find($id)->delete();
        Flash::success('Cotizacion Detalle deleted successfully.');
        return redirect(route('cotizacionDetalles.index'));
        $this->dispatch('refreshDatatable');
    }

    public function configure(): void{
        $this->setPrimaryKey('id');
        $this->setTableAttributes([
            'class' => 'table-bordered table-sm table-hover table-striped table-responsive-sm',
        ]);

        $this->setTheadAttributes([
            'default' => true,
            'class' => 'bg-primary text-white'
        ]);

        $this->setThAttributes( function($column) {
            return [
                'class' => 'text-white',
                'style' => 'font-size: 0.75rem'
            ];
        });

        $this->setTdAttributes( function($column) {
            return ['style' => 'font-size: 0.85rem'];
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
    //    return Excel::download(new CotizacionDetalleExport($selected), 'cotizacionDetalles.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Categoria", "producto.corte.corteCategoria.name")
                ->sortable()
                ->searchable(),
            Column::make("Producto", "producto.corte.name")
                ->sortable()
                ->searchable(),
            Column::make("Producto", "producto.productoEmpaque.name")
                ->sortable()
                ->searchable(),
            Column::make("Precio", "precio")
                ->sortable()
                ->searchable(),
            Column::make("Peso Solicitado", "peso_solicitado")
                ->sortable()
                ->searchable(),
            Column::make("Subtotal Solicitado", "subtotal_solicitado")
                ->sortable()
                ->searchable(),
            Column::make("Peso Real Real", "peso_real_real")
                ->sortable()
                ->searchable(),
            Column::make("Subtotal Real", "subtotal_real")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    // 'showUrl' => route('cotizacionDetalles.show', $row->id),
                    // 'editUrl' => route('cotizacionDetalles.edit', $row->id),
                    // 'editPermission' => 'cotizacionDetalles.edit',
                    'deletePermission' => 'cotizacionDetalles.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
