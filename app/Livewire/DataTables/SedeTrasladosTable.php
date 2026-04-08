<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Models\SedeTraslado;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Exports\SedeTrasladosExportFromView;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;


class SedeTrasladosTable extends DataTableComponent
{
    //protected $model = SedeTraslado::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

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

        return $query; 
    }

    public function deleteRecord($id){
        SedeTraslado::find($id)->delete();
        Flash::success('Sede Traslado deleted successfully.');
        return redirect(route('sedeTraslados.index'));
        $this->dispatch('refreshDatatable');
    }

    public function configure(): void{

        $this->setFilterLayoutSlideDown();
        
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
            Column::make("User Completa", "userCompleta.name")
                ->sortable()
                ->searchable(),
            Column::make("User Repartidor", "userRepartidor.name")
                ->sortable()
                ->searchable(),
            Column::make("User Recibe", "userRecibe.name")
                ->sortable()
                ->searchable(),
            Column::make("Peso Enviado", "id")
                ->format(
                    function($value, $row, Column $column){ 

                        if($row->fecha_completado != null){
                            return number_format($row->sedeTrasladoDetalles()->sum('peso_real'), 2, '.', ',');
                        }

                        return number_format($row->sedeTrasladoDetalles()->sum('peso'), 2, '.', ',');
                    }
                ),
            Column::make("Peso Recibido", "id")
                ->format(
                    function($value, $row, Column $column){ 

                        if($row->fecha_completado != null){
                            return number_format($row->sedeTrasladoDetalles()->sum('peso_recibido'), 2, '.', ',');
                        }

                        return '-';
                    }
                ),
            // Column::make("Comentario Envia", "comentario_envia")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Comentario Repartidor", "comentario_repartidor")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Comentario Recibe", "comentario_recibe")
            //     ->sortable()
            //     ->searchable(),
            Column::make("Creado", "fecha")
                ->sortable()
                ->searchable(),
            Column::make("Completado", "fecha_completado")
                ->sortable()
                ->searchable(),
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
                fn($value, $row, Column $column) => view('common.livewire-tables.traslados_actions', [
                    'showUrl' => route('sedeTraslados.show', $row->id),
                    'editUrl' => route('sedeTraslados.edit', $row->id),
                    'pdfUrl' => route('sedeTraslados.pdf', ['id' => $row->id, 'titulo' => 
                        ($row->fecha_completado == null ? 'Comanda' : ($row->fecha_enviado == null ? 'Envio' : 'Recepción'))
                    ]),
                    'completarUrl' => route('sedeTraslados.completar', $row->id),
                    'fecha_completado' => $row->fecha_completado,
                    'fecha_enviado' => $row->fecha_enviado,
                    'user_repartidor_id' => $row->user_repartidor_id,
                    'repartidorUrl' => route('sedeTraslados.asignarPiloto', $row->id),
                    'editPermission' => 'sedeTraslados.edit',
                    'completarPermission' => 'sedeTraslados.completar',
                    'deliveryPermission' => 'sedeTraslados.delivery',
                    'deletePermission' => 'sedeTraslados.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }

    public function filters(): array {
        return [
            SelectFilter::make('Estatus')
            ->options([
                '' => 'TODAS',
                '1' => 'CREADO',
                '2' => 'COMPLETADO',
                '3' => 'ENVIADO',
                '4' => 'RECIBIDO',
            ])
            ->filter(function(Builder $builder, string $value) {
                
                if($value == ''){
                    return $builder;
                }

                if($value == '1'){
                    return $builder->whereNull('fecha_enviado')->whereNull('fecha_recibido')->whereNull('fecha_completado');
                }

                if($value == '2'){
                    return $builder->whereNull('fecha_enviado')->whereNull('fecha_recibido')->whereNotNull('fecha_completado');
                }

                if($value == '3'){
                    return $builder->whereNotNull('fecha_enviado')->whereNull('fecha_recibido');
                }

                if($value == '4'){
                    return $builder->whereNotNull('fecha_recibido');
                }
            })
            
            ,

        ];
    }
}
