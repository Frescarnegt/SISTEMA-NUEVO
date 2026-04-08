<?php

namespace App\Livewire\DataTables;

use Date;
use App\Models\Pago;
use App\Models\LogErrore;
use Laracasts\Flash\Flash;
use App\Exports\PagosExport;
use App\Models\Cotizacione;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\DateColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Barryvdh\Snappy\Facades\SnappyPdf;

class PagosTable extends DataTableComponent
{
    //protected $model = Pago::class;

    private $id;
    private $relation_name;
    private $type;

    public function mount($id = null, $relation_name = null, $type = null): void
    {
        if ($id != null) {
            $this->id = $id;
        }

        if ($relation_name != null) {
            $this->relation_name = $relation_name;
        }

        if ($type != null) {
            $this->type = $type;
        }
    }

    public function builder(): Builder
    {

        $query = Pago::query();

        if ($this->id != null && $this->relation_name != null) {
            if ($this->type == 'BelongsToMany') {
                $id = $this->id;
                $query = $query->whereHas($this->relation_name . 's', function (Builder $query) use ($id) {
                    $query->where('id', $id);
                });
            }

            if ($this->type == 'HasMany') {
                $query = $query->where($this->relation_name . '_id', $this->id);
            }
        }

        return $query;
    }

    public function filters(): array
    {
        return [
            DateFilter::make('Fecha Inicio')
                ->filter(function (Builder $builder, string $value) {
                    $builder->whereDate('pagos.created_at', '>=', $value);
                }),
            DateFilter::make('Fecha Fin')
                ->filter(function (Builder $builder, string $value) {
                    $builder->whereDate('pagos.created_at', '<=', $value);
                }),
        ];
    }

    protected $listeners = ['deleteRecord' => 'deleteRecord'];

    public function deleteRecord($id)
    {

        try {
            DB::beginTransaction();
            /** @var Pago $pago */
            $pago = Pago::find($id);

            if (empty($pago)) {
                Flash::error('Pago not found');

                return redirect(route('pagos.index'));
            }

            $cotizacion = Cotizacione::find($pago->cotizacione_id);

            if ($cotizacion->venta_statu_id == 10) {
                $cotizacion->venta_statu_id = 9; // Cambiamos el estado a entregado al cliente
                $cotizacion->save();
            }

            // Eliminamos el pago
            $pago->delete();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage() . ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Pago::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Pago deleted successfully.');


        Flash::success('Pago deleted successfully.');
        return redirect(route('pagos.index'));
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
        return [
            'export' => 'Exportar Excel',
            'exportPdf' => 'Exportar PDF',
        ];
    }

    public function export()
    {
        $selected = $this->getSelected();
        $this->clearSelected();

        $query = Pago::query()->whereIn('id', $selected);

        return Excel::download(new PagosExport($query), 'pagos.xlsx');
    }

    public function exportPdf()
    {
        $selected = $this->getSelected();
        $this->clearSelected();

        $pagos = Pago::query()->whereIn('id', $selected)->get();

        $pdf = SnappyPdf::loadView('exports.PDF.pagos', compact('pagos'));
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'pagos.pdf');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Cotizacione", "cotizacion.id")
                ->sortable()
                ->searchable(),
            DateColumn::make("Fecha", "created_at")
                ->sortable()
                ->searchable(),
            Column::make("Cliente", "cliente.name")
                ->sortable()
                ->searchable(),
            Column::make("Valor", "valor")
                ->sortable()
                ->searchable(),
            Column::make("Pago Tipo", "pagoTipo.name")
                ->sortable()
                ->searchable(),
            Column::make("Neolink", "confirmacion_neolink")
                ->sortable()
                ->searchable(),
            Column::make("Transferencia", "confirmacion_transferencia")
                ->sortable()
                ->searchable(),
            Column::make("Cheque", "numero_cheque")
                ->sortable()
                ->searchable(),
            Column::make("banco", "nombre_banco")
                ->sortable()
                ->searchable(),
            Column::make("Numero Retencion", "numero_retencion")
                ->sortable()
                ->searchable(),
            Column::make("User", "user.name")
                ->sortable()
                ->searchable(),
            Column::make(__("Actions"), 'id')
                ->format(
                    fn($value, $row, Column $column) => view('common.livewire-tables.actions', [
                        'showUrl' => route('pagos.show', $row->id),
                        'editUrl' => route('pagos.edit', $row->id),
                        'editPermission' => 'pagos.edit',
                        'deletePermission' => 'pagos.delete',
                        'recordId' => $row->id,
                    ])
                )
        ];
    }
}
