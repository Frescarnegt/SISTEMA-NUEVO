<?php
 

namespace App\Livewire\DataTables;

use App\Models\Customer;
use Laracasts\Flash\Flash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\SumColumn;

class CustomersTable extends DataTableComponent
{
    protected $model = Customer::class;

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

        $query = Customer::query();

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
        Customer::find($id)->delete();
        Flash::success('Customer deleted successfully.');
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
        
        $this->setSortDesc('saldo');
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
    //    return Excel::download(new CustomerExport($selected), 'customers.xlsx');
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
            SumColumn::make("entradas")
            ->setDataSource('transactions', 'amount_in'),
            SumColumn::make("salidas")
            ->setDataSource('transactions', 'amount_out'),
            Column::make("Saldo", 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.balance', [
                    'row' => $row
                ])
            )
            ->footer(function($rows) {
                return  view('common.livewire-tables.balance_footer', [
                    'rows' => $rows
                ]);
            })
            
            ->sortable(),
            Column::make("Actions", 'id')
            ->format(
                fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                    'showUrl' => route('customers.show', $row->id),
                    'editUrl' => route('customers.edit', $row->id),
                    'editPermission' => 'customers.edit',
                    'deletePermission' => 'customers.delete',
                    'recordId' => $row->id,
                ])
            )
        ];
    }
}
