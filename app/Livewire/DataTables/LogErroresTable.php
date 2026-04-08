<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\LogErrore;

class LogErroresTable extends DataTableComponent
{
    //protected $model = LogErrore::class;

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

        $query = LogErrore::query();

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
        LogErrore::find($id)->delete();
        Flash::success('Log Errore deleted successfully.');
        return redirect(route('logErrores.index'));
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
    //    return Excel::download(new LogErroreExport($selected), 'logErrores.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            // Column::make("Sede Id", "sede_id")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Punto Venta Id", "punto_venta_id")
            //     ->sortable()
            //     ->searchable(),
            Column::make("User", "user.name")
                ->sortable()
                ->searchable(),
            Column::make("Description", "description")
                ->sortable()
                ->searchable(),
            Column::make("Modelo", "modelo")
                ->sortable()
                ->searchable(),
            Column::make("Fecha", "created_at")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('logErrores.show', $row->id),
                    'editUrl' => route('logErrores.edit', $row->id),
                    'editPermission' => 'logErrores.edit',
                    'deletePermission' => 'logErrores.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
