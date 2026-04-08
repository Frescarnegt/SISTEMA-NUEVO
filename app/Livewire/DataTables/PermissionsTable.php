<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Permission;

class PermissionsTable extends DataTableComponent
{
    //protected $model = Permission::class;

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

        $query = Permission::query();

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

        
        if(auth()->user()->hasRole('DEV')){
            return $query;
        }

        $user_permissions = auth()->user()->getAllPermissions()->pluck('id')->toArray();
        $query = $query->whereIn('id',$user_permissions);
        return $query;
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id)
    {
        Permission::find($id)->delete();
        Flash::success('Permission deleted successfully.');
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
    //    return Excel::download(new PermissionExport($selected), 'permissions.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Name", "name")
                ->sortable()
                ->searchable(),
            Column::make("Description", "description")
                ->sortable()
                ->searchable(),
            Column::make("Guard Name", "guard_name")
                ->sortable()
                ->searchable(),
            Column::make("Actions", 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('permissions.show', $row->id),
                    'editUrl' => route('permissions.edit', $row->id),
                    'editPermission' => 'permissions.edit',
                    'deletePermission' => 'permissions.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
