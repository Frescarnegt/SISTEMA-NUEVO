<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\SedeTraslado;
use App\Exports\SedeTrasladosExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class SedeRecepcionesTable extends DataTableComponent
{
    //protected $model = SedeTraslado::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('sedeTraslados');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('sedeTraslados',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = SedeTraslado::query();

        if(session()->get('sedeTraslados')){
            $this->id = session()->get('sedeTraslados')['id'];
            $this->relation_name = session()->get('sedeTraslados')['relation_name'];
            $this->type = session()->get('sedeTraslados')['type'];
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

        if(session()->get('sedeTraslados')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        $query = $query->where('fecha_enviado', '!=', null)->whereIn('sede_recibe_id', auth()->user()->sedes()->pluck('sede_id'));

        return $query;
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        SedeTraslado::find($id)->delete();
        Flash::success('Sede Traslado deleted successfully.');
        return redirect(route('sedeTraslados.index'));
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
    //    return Excel::download(new SedeTrasladoExport($selected), 'sedeTraslados.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Sede Envia", "sedeEnvia.name")
                ->sortable()
                ->searchable(),
            Column::make("Sede Recibe", "sedeRecibe.name")
                ->sortable()
                ->searchable(),
            Column::make("User Envia", "userEnvia.name")
                ->sortable()
                ->searchable(),
            Column::make("User Repartidor", "userRepartidor.name")
                ->sortable()
                ->searchable(),
            Column::make("User Recibe", "userRecibe.name")
                ->sortable()
                ->searchable(),
            Column::make("Peso Total", "id")
                ->format(
                    function($value, $row, Column $column){ 

                        if($row->fecha_recibido != null){
                            return number_format($row->sedeTrasladoDetalles()->sum('peso_recibido'), 2, '.', ',');
                        }

                        return number_format($row->sedeTrasladoDetalles()->sum('peso_real'), 2, '.', ',');
                    }
                ),
            // Column::make("Comentario Envia", "comentario_envia")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Comentario Recibe", "comentario_recibe")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Comentario Repartidor", "comentario_repartidor")
            //     ->sortable()
            //     ->searchable(),
            Column::make("Enviado", "fecha_enviado")
                ->sortable()
                ->searchable(),
            Column::make("Recibido", "fecha_recibido")
                ->sortable()
                ->searchable(),
            Column::make("Status", "status")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.recepciones_actions', [
                    'recepcionUrl' => route('sedeTraslados.recepcion', $row->id),
                    'fecha_recibido' => $row->fecha_recibido,
                ])
            )
        ];
    }
}
