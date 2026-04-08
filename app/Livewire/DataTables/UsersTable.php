<?php
 

namespace App\Livewire\DataTables;

use Laracasts\Flash\Flash;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;

class UsersTable extends DataTableComponent
{
    //protected $model = User::class;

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

        $min = auth()->user()->getMinRole();

        if($min <= 2){
            $min = $min - 1;
        }

        if($min == 0){
            $query = User::query();
        }elseif($min == 1){
            $query = User::query()->whereNot('id', 1);
        }else{
            $query = User::query()
            ->with('roles')
            ->whereHas('roles', function (Builder $query) use ($min) {
                $query->where('id', '>', $min);
            })
            ->whereDoesntHave('roles', function(Builder $query) use ($min){
                $query->where('id',  $min);
            });

            if($min > 1){
                $query->whereNot('id', auth()->user()->id);
            }
        }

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
        User::find($id)->delete();
        Flash::success('User deleted successfully.');
        return redirect(route('users.index'));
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

    public function export()
    {
       $selected = $this->getSelected();
    
       $this->clearSelected();
       return Excel::download(new UsersExport($selected), 'users.xlsx');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Name", "name")
                ->sortable()
                ->searchable(),
            Column::make("Username", "username")
                ->sortable()
                ->searchable(),
            Column::make("nombre de Cliente", 'id')
            -> format(function($value, $row){
                $return = '';

                if($row->cliente->count() > 0){
                    foreach($row->cliente as $cliente){
                        $return .= $cliente->name . ', ';
                    }
                }else{
                    $return = 'Sin cliente Asociado';
                }

                return $return;

            })
                ->sortable()
                ->searchable(),
            Column::make("Email", "email")
                ->sortable()
                ->searchable(),
            Column::make("Actions", 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('users.show', $row->id),
                    'editUrl' => route('users.edit', $row->id),
                    'editPermission' => 'users.edit',
                    'deletePermission' => 'users.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
