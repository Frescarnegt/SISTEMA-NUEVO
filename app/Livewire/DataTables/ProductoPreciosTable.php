<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ProductoPrecio;

class ProductoPreciosTable extends DataTableComponent
{
    //protected $model = ProductoPrecio::class;

    private $id;
    private $relation_name;
    private $type;

    public function mount($id = null, $relation_name = null, $type = null): void {
        if($id != null){
            $this->id = $id;
        }

        if($relation_name != null){
            $this->relation_name = $relation_name;
        }

        if($type != null){
            $this->type = $type;
        }
    }

    public function builder(): Builder {

        $query = ProductoPrecio::query();

        if($this->id != null && $this->relation_name != null){
            if($this->type == 'BelongsToMany'){
                $id = $this->id;
                $query = $query->whereHas($this->relation_name.'s', function (Builder $query) use ($id){
                    $query->where('id', $id);
                });
            }

            if($this->type == 'HasMany'){
                $query = $query->where($this->relation_name.'_id', $this->id);
            }
        }

        return $query; 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id)
    {
        ProductoPrecio::find($id)->delete();
        Flash::success('Producto Precio deleted successfully.');
        return redirect(route('productoPrecios.index'));
        $this->dispatch('refreshDatatable');
    }

    public function configure(): void
    {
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
    //    return Excel::download(new ProductoPrecioExport($selected), 'productoPrecios.xlsx');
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

            Column::make("Presentación", "producto.productoPresentacione.name")
                ->sortable()
                ->searchable(),

            Column::make("Empaque", "producto.productoEmpaque.name")
                ->sortable()
                ->searchable(),

            Column::make("DESDE LBS", "precioRegla.desde_libras")
                ->sortable()
                ->searchable(),

            Column::make("HASTA LBS", "precioRegla.hasta_libras")
                ->sortable()
                ->searchable(),
            
            Column::make("Precio", "precio")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('productoPrecios.show', $row->id),
                    'editUrl' => route('productoPrecios.edit', $row->id),
                    'editPermission' => 'productoPrecios.edit',
                    'deletePermission' => 'productoPrecios.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
