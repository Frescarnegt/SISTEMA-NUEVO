<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\AsignarCarniceroVenta;
use App\Exports\AsignarCarniceroVentasExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Doctrine\DBAL\Query;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class AsignarCarniceroVentasTable extends DataTableComponent
{
    //protected $model = AsignarCarniceroVenta::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('asignarCarniceroVentas');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('asignarCarniceroVentas',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = AsignarCarniceroVenta::query();

        if(session()->get('asignarCarniceroVentas')){
            $this->id = session()->get('asignarCarniceroVentas')['id'];
            $this->relation_name = session()->get('asignarCarniceroVentas')['relation_name'];
            $this->type = session()->get('asignarCarniceroVentas')['type'];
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

        $user = auth()->user()->id;

        // dd(auth()->user()->getMinRole());

        if(auth()->user()->getMinRole() > 2){
            $query->where('asignar_carnicero_ventas.user_id', $user);
        }

        // $query->where('asignar_carnicero_ventas.user_id', $user);

        if(session()->get('asignarCarniceroVentas')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query;
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        AsignarCarniceroVenta::find($id)->delete();
        Flash::success('Asignar Carnicero Venta deleted successfully.');
        return redirect(route('asignarCarniceroVentas.index'));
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
    //    return Excel::download(new AsignarCarniceroVentaExport($selected), 'asignarCarniceroVentas.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("User", "user.name")
                ->sortable()
                ->searchable(),
            Column::make("Cotizacione", "cotizacione.id")
                ->sortable()
                ->searchable(),
            Column::make("Venta", "venta.id")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.carnicero_asignar_actions', [
                    'completar' => route('cotizaciones.completar', $row->id),
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
