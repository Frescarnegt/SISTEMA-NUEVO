@php
    echo "<?php".PHP_EOL;
@endphp 

namespace {{ $config->namespaces->livewireTables }};

use Laracasts\Flash\Flash;
use {{ $config->namespaces->model }}\{{ $config->modelNames->name }};
use App\Exports\{{ $config->modelNames->name }}sExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\user_interface\Footer;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;


class {{ $config->modelNames->plural }}Table extends DataTableComponent
{
    //protected $model = {{ $config->modelNames->name }}::class;

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void {
       
        if($id != null && $relation_name != null && $type != null){
            $this->subQuery($id, $relation_name, $type);
        }else{
            session()->forget('{{ $config->modelNames->camelPlural }}');
        }
    }

    public function subQuery($id, $relation_name, $type){

        session()->put('{{ $config->modelNames->camelPlural }}',[
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder {

        $query = {{ $config->modelNames->name }}::query();

        if(session()->get('{{ $config->modelNames->camelPlural }}')){
            $this->id = session()->get('{{ $config->modelNames->camelPlural }}')['id'];
            $this->relation_name = session()->get('{{ $config->modelNames->camelPlural }}')['relation_name'];
            $this->type = session()->get('{{ $config->modelNames->camelPlural }}')['type'];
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

        if(session()->get('{{ $config->modelNames->camelPlural }}')){
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query; 
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id){
        {{ $config->modelNames->name }}::find($id)->delete();
@if($config->options->localized)
        Flash::success(__('messages.deleted', ['model' => __('models/{{ $config->modelNames->camelPlural }}.singular')]));
@else
        Flash::success('{{ $config->modelNames->human }} deleted successfully.');
@endif
        return redirect(route('{{ $config->modelNames->camelPlural }}.index'));
        $this->dispatch('refreshDatatable');
    }

    public function configure(): void{
        $this->setPrimaryKey('{{ $config->primaryName }}');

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
    //    return Excel::download(new {{ $config->modelNames->name }}Export($selected), '{{ $config->modelNames->camelPlural }}.xlsx');
    //}

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            {!! $columns !!},
            Column::make(__("Actions"), '{{ $config->primaryName }}')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('{{ $config->modelNames->camelPlural }}.show', $row->{{ $config->primaryName }}),
                    'editUrl' => route('{{ $config->modelNames->camelPlural }}.edit', $row->{{ $config->primaryName }}),
                    'editPermission' => '{{ $config->modelNames->camelPlural }}.edit',
                    'deletePermission' => '{{ $config->modelNames->camelPlural }}.delete',
                    'recordId' => $row->{{ $config->primaryName }},
                ])
            )
        ];
    }
}
