<?php


namespace App\Livewire\DataTables;

use App\Models\Cliente;
use Laracasts\Flash\Flash;
use App\Exports\ClienteExportFromView;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class ClientesTable extends DataTableComponent
{
    //protected $model = Cliente::class;

    public function filters(): array
    {
        return [
            SelectFilter::make('Precios Especiales')
                ->options([
                    '' => 'Todos',
                    'con_precios' => 'Con Precios Especiales',
                    'sin_precios' => 'Sin Precios Especiales',
                ])
                ->filter(function (Builder $builder, string $value) {
                    if ($value === 'con_precios') {
                        $builder->whereHas('productoPrecios');
                    } elseif ($value === 'sin_precios') {
                        $builder->whereDoesntHave('productoPrecios');
                    }
                }),
        ];
    }

    private $id;
    private $relation_name;
    private $type;
    private $data_selected = [];

    public function mount($id = null, $relation_name = null, $type = null): void
    {
        if ($id != null && $relation_name != null && $type != null) {
            $this->subQuery($id, $relation_name, $type);
        } else {
            session()->forget('clientes');
        }
    }

    public function subQuery($id, $relation_name, $type)
    {

        session()->put('clientes', [
            'id' => $id,
            'relation_name' => $relation_name,
            'type' => $type
        ]);
    }

    public function builder(): Builder
    {

        $query = Cliente::query();

        if (session()->get('clientes')) {
            $this->id = session()->get('clientes')['id'];
            $this->relation_name = session()->get('clientes')['relation_name'];
            $this->type = session()->get('clientes')['type'];
        }

        if ($this->id != null && $this->relation_name != null) {
            if ($this->type == 'BelongsToMany') {
                $id = $this->id;
                $query = $query->with($this->relation_name . 's')->whereHas($this->relation_name . 's', function (Builder $query) use ($id) {
                    $query->where('id', $id);
                });
            }

            if ($this->type == 'HasMany') {
                $query = $query->with($this->relation_name)->where($this->relation_name . '_id', $this->id);
            }
        }

        if (session()->get('clientes')) {
            $this->setSelected($query->get()->toArray());
            $this->data_selected = $query->get();
        }

        return $query;
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id)
    {
        Cliente::find($id)->delete();
        Flash::success('Cliente deleted successfully.');
        return redirect(route('clientes.index'));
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

        $this->setThAttributes(function ($column) {
            return [
                'class' => 'text-white px-1',
                'style' => 'font-size: 0.6rem; text-align: center'
            ];
        });

        $this->setTdAttributes(function ($column) {
            return [
                'class' => 'px-1',
                'style' => 'font-size: 0.75rem'
            ];
        });

        $this->setSortDesc('id');
    }

    public function bulkActions(): array
    {

        if (auth()->user()->hasRole('SUPERADMIN')) {
            return [
                'export' => 'Export',
            ];
        } else {
            return [];
        }
    }

    public function export()
    {
        if (!session()->get('transactions')) {
            $this->data_selected = $this->getSelected();
        }

        $this->clearSelected();
        return Excel::download(new ClienteExportFromView($this->data_selected), 'clientes.xlsx');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            // Column::make("Cliente Tipo", "clienteTipo.name")
            //     ->sortable()
            //     ->searchable(),
            Column::make("Name", "name")
                ->sortable()
                ->searchable(),
            // Column::make("Email", "email")
            //     ->sortable()
            //     ->searchable(),
            Column::make("Nit", "nit")
                ->sortable()
                ->searchable(),
            // Column::make("Direccion", 'id')
            //     ->format( function($value, $column, $row) {
            //         $registro = $column->clienteDirecciones->where('principal', 1)->first();
            //         $completa = $registro->direccion .', '.$registro->municipio. ', '. $registro->departamento ?? '';
            //         return $completa;
            //     }),
            Column::make("Telefono", 'id')
                ->format(function ($value, $column, $row) {
                    $registro = $column->clienteTelefonos->where('principal', 'SI')->first()->numero ?? '';

                    return $registro;
                })
                ->searchable(),
            // Column::make("Dpi", "dpi")
            //     ->sortable()
            //     ->searchable(),
            // Column::make("Nombre A Facturar", "nombre_a_facturar")
            //     ->sortable()
            //     ->searchable(),
            Column::make("Saldo", "id")
                ->format(function ($value, $column, $row) {

                    $cotizaciones_pendientes = $column->cotizaciones()->where('venta_statu_id', 9)->get();
                    $saldo = 0;

                    foreach ($cotizaciones_pendientes as $cotizacion) {
                        $pagos = $cotizacion->pagos->sum('valor');
                        $total_real = $cotizacion->total_real;
                        $pendiente = $total_real - $pagos;
                        $saldo += $pendiente;
                    }

                    $saldo = number_format($saldo, 2);

                    return $saldo;
                })
                ->sortable()
                ->searchable(),
            Column::make("Limite Credito", "limite_credito")
                ->sortable()
                ->searchable(),
            Column::make("Dias Credito", "dias_credito")
                ->sortable()
                ->searchable(),
            Column::make("Facturas Permitidas", "facturas_permitidas")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
                ->format(
                    fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                        'showUrl' => route('clientes.show', $row->id),
                        'editUrl' => route('clientes.edit', $row->id),
                        'editPermission' => 'clientes.edit',
                        'deletePermission' => 'clientes.delete',
                        'recordId' => $row->id,
                    ])
                )
        ];
    }
}
