<div x-data="reportesReporteClientes()" x-init="inicio()" class="">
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
                <div class="col-md-3">
                    <div class="form-group">
                        <input type="number" class="form-control" x-model="n_clientes" min="1" max="100">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header pt-3 pb-0">
            <h5>
                <i class="fas fa-chart-line"></i> Reporte los Mejores Clientes
                <span x-text="change"></span>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Sede</th>
                            <th>Id Cliente</th>
                            <th>Nombre</th>
                            <th>VENDIDO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="cliente in clientes" >
                            <tr>
                                <td class="py-1">
                                    <span x-text="cliente.sede.name"></span>
                                </td>
                                <td class="py-1">
                                    <span x-text="cliente.cliente_id"></span>
                                </td>
                                
                                <td class="py-1">
                                    <span x-text="cliente.cliente.name"></span>
                                </td>

                                <td class="py-1 text-end">
                                    <span x-text="'Q.'+moneda(cliente.total)"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                    {{-- <tfoot>
                        <tr>
                            <th>Total</th>
                            <th class="text-end">
                                <span x-text="'Q.'+moneda(cotizaciones.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) )"></span>
                            </th>
                            <th class="text-end">
                                <span x-text="'Q.'+moneda(facturado.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                            </th>
                            <th class="text-end">
                                <span x-text="'Q.'+moneda(cotizaciones.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0) + facturado.reduce((acumulador, valorActual) => { return acumulador + parseFloat(valorActual.total);}, 0))"></span>
                            </th>                            
                        </tr>
                    </tfoot> --}}
                </table>
            </div>
        </div>
    </div>
    @include("livewire.reportes.reporte-clientes.reportes-reporte-clientes-alpine")
</div>