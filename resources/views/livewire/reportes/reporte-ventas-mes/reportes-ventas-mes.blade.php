<div x-data="reportesVentasMes()" x-init="inicio()" class="">
    <div class="card mb-2">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <select class="form-control" x-model="sede_selected">
                            <option value="">TODAS LAS SEDES</option>
                            <template x-for="sede in sedes">
                                <option :value="sede.id" x-text="sede.name"></option>
                            </template>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <input type="date" class="form-control" x-model="fecha_inicio" :max="moment().format('YYYY-MM-DD')">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <input type="date" class="form-control" x-model="fecha_fin" :max="moment().format('YYYY-MM-DD')">
                    </div>
                </div>
                <div class="col-3 text-end">
                    <button class="btn btn-danger" @click="$wire.exportarReporte(fecha_inicio, fecha_fin, sede_selected)" wire:loading.attr="disabled" wire:target="exportarReporte">
                        <i class="fas fa-file-pdf"></i> Exportar a PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header pt-3 pb-0">
            <h5>
                <i class="fas fa-chart-line"></i> Reporte de ventas del mes
                <span x-text="change"></span>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Ventas SIN FACTURA</th>
                            <th>Ventas CON FACTURA</th>
                            <th>Ventas TOTALES</th>
                            {{-- <th>Cobros del día</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="i in dias">
                            <tr>
                                <td class="py-1">
                                    <span x-text="moment(fecha_inicio).add(i-1, 'days').format('DD/MM/YYYY')"></span>
                                </td>

                                <td class="py-1 text-end">
                                    <span
                                        x-text="'Q.'+moneda(cotizaciones.filter(cotizacion => cotizacion.fecha == moment(fecha_inicio).add(i-1, 'days').format('YYYY-MM-DD') ).reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) )"></span>
                                </td>

                                <td class="py-1 text-end">
                                    <span
                                        x-text="'Q.'+moneda(facturado.filter(cotizacion => cotizacion.fecha == moment(fecha_inicio).add(i-1, 'days').format('YYYY-MM-DD') ).reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                                </td>
                                <td class="py-1 text-end">
                                    <span
                                        x-text="'Q.'+moneda(cotizaciones.filter(cotizacion => cotizacion.fecha == moment(fecha_inicio).add(i-1, 'days').format('YYYY-MM-DD') ).reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) + facturado.filter(cotizacion => cotizacion.fecha == moment(fecha_inicio).add(i-1, 'days').format('YYYY-MM-DD') ).reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                                </td>
                                {{-- <td class="py-1 text-end">
                                    <span
                                        x-text="'Q.'+moneda(cobros.filter(cotizacion => cotizacion.fecha == moment(fecha_inicio).add(i-1, 'days').format('YYYY-MM-DD') ).reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))">></span>
                                </td> --}}

                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th class="text-end">
                                <span
                                    x-text="'Q.'+moneda(cotizaciones.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) )"></span>
                            </th>
                            <th class="text-end">
                                <span
                                    x-text="'Q.'+moneda(facturado.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                            </th>
                            <th class="text-end">
                                <span
                                    x-text="'Q.'+moneda(cotizaciones.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) + facturado.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                            </th>
                            {{-- <th class="text-end">
                                <span
                                    x-text="'Q.'+moneda(cobros.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                            </th> --}}

                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @include("livewire.reportes.reporte-ventas-mes.reportes-ventas-mes-alpine")
</div>