@{!! $dataTable->table(['width' => '100%', 'class' => 'table table-sm table-striped table-bordered table-hover border']) !!}

@@push('scripts')
    @{!! $dataTable->scripts() !!}
    <script>
        $(function () {
            var dt = window.LaravelDataTables["dataTableBuilder"];
            dt.on('draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
            });
        })
    </script>
@@endpush