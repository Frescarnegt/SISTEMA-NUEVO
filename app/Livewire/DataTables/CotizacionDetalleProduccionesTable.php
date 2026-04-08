<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\CotizacionDetalleProduccione;
use App\Exports\CotizacionDetalleProduccionesExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class CotizacionDetalleProduccionesTable extends DataTableComponent
{
    //protected $model = CotizacionDetalleProduccione::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('cotizacionDetalleProducciones');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('cotizacionDetalleProducciones',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = CotizacionDetalleProduccione::query();

        if(session()->get('cotizacionDetalleProducciones')){
            $this->id = session()->get('cotizacionDetalleProducciones')['id'];
            $this->relation_name = session()->get('cotizacionDetalleProducciones')['relation_name'];
            $this->type = session()->get('cotizacionDetalleProducciones')['type'];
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

        if(session()->get('cotizacionDetalleProducciones')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query; 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        CotizacionDetalleProduccione::find($id)->delete();
        Flash::success('Cotizacion Detalle Produccione deleted successfully.');
        return redirect(route('cotizacionDetalleProducciones.index'));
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
        
        $this->setSortDesc('date');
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
    //    return Excel::download(new CotizacionDetalleProduccioneExport($selected), 'cotizacionDetalleProducciones.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Cotizacione", "cotizacione.id")
                ->sortable()
                ->searchable(),
            Column::make("Cotizacion Detalle", "cotizacionDetalle.id")
                ->sortable()
                ->searchable(),
            Column::make("Producto Produccione", "productoProduccione.id")
                ->sortable()
                ->searchable(),
            Column::make("Peso", "peso")
                ->sortable()
                ->searchable(),
            Column::make("Precio", "precio")
                ->sortable()
                ->searchable(),
            Column::make("Subtotal", "subtotal")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('cotizacionDetalleProducciones.show', $row->id),
                    'editUrl' => route('cotizacionDetalleProducciones.edit', $row->id),
                    'editPermission' => 'cotizacionDetalleProducciones.edit',
                    'deletePermission' => 'cotizacionDetalleProducciones.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
