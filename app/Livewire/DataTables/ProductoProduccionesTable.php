<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\ProductoProduccione;
use App\Exports\ProductoProduccionesExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class ProductoProduccionesTable extends DataTableComponent
{
    //protected $model = ProductoProduccione::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('productoProducciones');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('productoProducciones',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = ProductoProduccione::query();

        if(session()->get('productoProducciones')){
            $this->id = session()->get('productoProducciones')['id'];
            $this->relation_name = session()->get('productoProducciones')['relation_name'];
            $this->type = session()->get('productoProducciones')['type'];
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

        if(session()->get('productoProducciones')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query; 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        ProductoProduccione::find($id)->delete();
        Flash::success('Producto Produccione deleted successfully.');
        return redirect(route('productoProducciones.index'));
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
    //    return Excel::download(new ProductoProduccioneExport($selected), 'productoProducciones.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Producto", "producto.corte.name")
                ->sortable()
                ->searchable(),
            Column::make("Producto", "producto.productoPresentacione.name")
                    ->sortable()
                    ->searchable(),
            Column::make("Producto", "producto.productoEmpaque.name")
                ->sortable()
                ->searchable(),
            Column::make("Sede", "sede.name")
                ->sortable()
                ->searchable(),
            Column::make("Codigo Barra", "codigo_barra")
                ->sortable()
                ->searchable(),
            Column::make("Plu", "plu")
                ->sortable()
                ->searchable(),
            Column::make("Fecha", "fecha")
                ->sortable()
                ->searchable(),
            Column::make("Secuencial", "secuencial")
                ->sortable()
                ->searchable(),
            Column::make("Peso", "peso")
                ->sortable()
                ->searchable(),
            Column::make("Usuario Empacador", "usuario_empacador")
                ->sortable()
                ->searchable(),
            Column::make("Vendido", "vendido")
                ->sortable()
                ->searchable(),
            Column::make("Reservado", "reservado")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('productoProducciones.show', $row->id),
                    'editUrl' => route('productoProducciones.edit', $row->id),
                    'editPermission' => 'productoProducciones.edit',
                    'deletePermission' => 'productoProducciones.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
