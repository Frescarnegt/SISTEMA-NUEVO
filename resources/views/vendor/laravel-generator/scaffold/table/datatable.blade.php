@php
    echo "<?php".PHP_EOL;
@endphp

namespace {{ $config->namespaces->dataTables }};

use {{ $config->namespaces->model }}\{{ $config->modelNames->name }};
@if($config->options->localized)
use Yajra\DataTables\Html\Column;
@endif
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;

class {{ $config->modelNames->name }}DataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
        ->addColumn('opciones', function({{ $config->modelNames->name }} ${{ $config->modelNames->camel }}){ 
            $id = ${{ $config->modelNames->camel }}->id;
            
            return view('admin.{{ $config->modelNames->snakePlural }}.datatables_actions',[
                '{{ $config->modelNames->snakePlural }}' => ${{ $config->modelNames->camel }},
                'id' => $id,
            ])->render();
        })
        ->rawColumns(['opciones','id'])
        ;
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\{{ $config->modelNames->name }} $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query({{ $config->modelNames->name }} $model)
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
        ->columns($this->getColumns())
        ->minifiedAjax()
        ->parameters([
            'responsive' => true,
            'dom'       => '
                <"row mb-2"
                    <"col-sm-12 col-md-6" B>
                    <"col-sm-12 col-md-6" f>
                >
                rt
                <"row "
                    <"col-sm-6   pt-2  " l>
                    <"col-sm-6   text-right" i>
                    <"col-sm-12  " p>
                >',
            'stateSave' => true,
            'order'     => [[0, 'desc']],
            'buttons' => [
                [
                    'extend' => 'collection',
                    'className' => 'btn btn-outline-secondary dropdown-toggle ',
                    'text' => '<i class="fal fa-download"></i> Exportar',
                    'buttons' => [
                        [ 
                            'extend' => 'excel', 
                            'text' =>'<span class="font-small-4 me-50 bg-primary" >Excel <i class="fad fa-file-csv"></i></span>',
                            'exportOptions' => [
                                'columns'=> ":visible:not(.not-export-col)",
                            ],
                            'orientation' => 'landscape',
                            'pageSize' => 'LETTER',
                        ],
                        [
                            'extend' => 'pdf',
                            'text' =>'<span class="font-small-4 me-50 ">PDF <i class="fad fa-file-csv"></i></span>',
                            'exportOptions' => [
                                'columns' => ":visible:not(.not-export-col)",
                            ],
                            'orientation' => 'landscape',
                            'pageSize' => 'LETTER',
                            'messageTop' => 'Generado por ' . auth()->user()->name . ' el ' . today()->format('d/m/Y'),
                            'messageBottom' => '',
                            'footer' => true
                        ],
                    ]
                ],
                [
                    'extend' => 'print', 
                    'className' => 'btn btn-default btn-sm no-corner', 
                    'text' => '<i class="fal fa-print"></i> Imprimir',

                    'exportOptions' => [
                        'columns' => ':visible:not(.not-export-col)',
                    ],
                    'orientation' => 'landscape',
                    'pageSize' => 'LETTER',
                    'messageTop' => 'Creado por ' . auth()->user()->name . ' el ' . today()->format('d/M/Y H:i:s'),
                ],
                [
                    'extend' => 'reset', 
                    'className' => 'btn btn-default btn-sm no-corner', 
                    'text' => '<i class="fal fa-undo"></i> Reiniciar'
                ],
                [
                    'extend' => 'colvis', 
                    'className' => 'btn btn-default btn-sm no-corner', 
                    'text' => '<i class="fal fa-sync"></i> Columnas'
                ],
            ],
            'language' => [
                "url" => asset("lang/dataTables_es_es.json"),
                "paginate" => [
                    // remove previous & next text from pagination
                    "previous" => '&nbsp; ',
                    "next" => '&nbsp;',
                    "Anterior" => '&nbsp; ',
                    "Siguiente" => '&nbsp;'
                ]
            ],
        ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make('id'),
            {!! $columns !!},
            Column::make('opciones')
            ->title('Opciones')
            ->orderable(false)
            ->searchable(false)
            ->printable(false)
            ->exportable(false)
            ->width('120px'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename():string
    {
        return '{{ $config->modelNames->snakePlural }}_datatable_' . time();
    }
}
